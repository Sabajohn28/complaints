import React, { useEffect, useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  ActivityIndicator,
  RefreshControl,
  Alert,
  TouchableOpacity,
} from 'react-native';

import AppHeader from '../components/AppHeader';
import { getUserData } from '../../storage/auth';
import { API_BASE } from '../../config/api';

const BASE_URL = `${API_BASE}/notifications.php`;

export default function NotificationScreen() {
  const [notifications, setNotifications] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);

  const [userId, setUserId] = useState<string | null>(null);

  const fetchNotifications = async (id: number) => {
    try {
      setLoading(true);

      const url = `${BASE_URL}?user_id=${id}`;
      console.log('🔔 Request URL:', url);

      const res = await fetch(url);

      // 🔥 IMPORTANT: prevent silent JSON crashes
      const text = await res.text();
      console.log('🔔 RAW RESPONSE:', text);

      let json;
      try {
        json = JSON.parse(text);
      } catch (err) {
        console.log('❌ JSON Parse Error:', err);
        setNotifications([]);
        return;
      }

      console.log('🔔 PARSED JSON:', json);

      if (json?.success && Array.isArray(json.data)) {
        setNotifications([...json.data]); // force re-render
      } else {
        setNotifications([]);
      }
    } catch (error) {
      console.log('❌ Notification error:', error);
      setNotifications([]);
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  };

  useEffect(() => {
    loadUserId();
  }, []);

  const loadUserId = async () => {
    try {
      const auth = await getUserData();
      if (!auth || !auth.user_id) {
        console.log('User not logged in');
        return;
      }

      // ensure we store as string but pass number to fetch
      setUserId(String(auth.user_id));
      fetchNotifications(Number(auth.user_id));
    } catch (error) {
      console.log('Error fetching user data:', error);
      Alert.alert('Error', 'Failed to fetch user data');
    }
  };

  const onRefresh = () => {
    if (!userId) {
      console.log('User ID not available for refresh');
      return;
    }
    setRefreshing(true);
    fetchNotifications(Number(userId));
  };

  const markRead = async (id: number) => {
    try {
      await fetch(`${API_BASE}/mark_notification_read.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id }),
      });
    } catch (err) {
      console.log('Mark read error:', err);
    }
  };

  const markAllRead = async () => {
    if (!userId) return;
    try {
      await fetch(`${API_BASE}/mark_all_notifications_read.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ user_id: Number(userId) }),
      });
      fetchNotifications(Number(userId));
    } catch (err) {
      console.log('Mark all read error:', err);
    }
  };

  const handleTap = (item: any) => {
    if (item.is_read === 0) {
      markRead(item.id);
      setNotifications((prev) =>
        prev.map((n) =>
          n.id === item.id ? { ...n, is_read: 1 } : n
        )
      );
    }
  };

  const NotificationCard = ({ item }: any) => (
    <TouchableOpacity
      style={[
        styles.card,
        item.is_read === 0 && styles.unreadCard,
      ]}
      onPress={() => handleTap(item)}
    >
      <Text style={styles.title}>
        {item.title || 'No title'}
      </Text>

      <Text style={styles.message}>
        {item.message || 'No message'}
      </Text>

      <Text style={styles.date}>
        {item.created_at
          ? new Date(item.created_at).toLocaleString()
          : ''}
      </Text>

      {item.is_read === 0 && <View style={styles.unreadDot} />}

      {item.is_read === 0 && (
        <TouchableOpacity
          style={styles.markReadBtn}
          onPress={() => handleTap(item)}
        >
          <Text style={styles.markReadText}>Mark as read</Text>
        </TouchableOpacity>
      )}
    </TouchableOpacity>
  );

  if (loading) {
    return (
      <View style={styles.center}>
        <ActivityIndicator size="large" color="#3498db" />
        <Text style={{ marginTop: 10 }}>
          Loading notifications...
        </Text>
      </View>
    );
  }

  return (
    <View style={styles.container}>
      <AppHeader />

      <ScrollView
        contentContainerStyle={styles.content}
        refreshControl={
          <RefreshControl
            refreshing={refreshing}
            onRefresh={onRefresh}
          />
        }
      >
        <Text style={styles.headerTitle}>
          Notifications
        </Text>

        {notifications.some((n) => n.is_read === 0) && (
          <TouchableOpacity
            style={styles.markAllBtn}
            onPress={markAllRead}
          >
            <Text style={styles.markAllText}>
              Mark all as read
            </Text>
          </TouchableOpacity>
        )}

        {!loading && notifications.length === 0 ? (
          <View style={styles.empty}>
            <Text>No notifications found</Text>
          </View>
        ) : (
          (Array.isArray(notifications)
            ? notifications
            : []
          ).map(item => (
            <NotificationCard key={item.id} item={item} />
          ))
        )}
      </ScrollView>
    </View>
  );
}

/* ================= STYLES ================= */

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f4f6f9',
  },

  content: {
    padding: 15,
    paddingBottom: 30,
  },

  headerTitle: {
    fontSize: 22,
    fontWeight: 'bold',
    marginBottom: 15,
  },

  markAllBtn: {
    alignSelf: 'flex-end',
    backgroundColor: '#0056A6',
    paddingHorizontal: 14,
    paddingVertical: 8,
    borderRadius: 8,
    marginBottom: 12,
  },

  markAllText: {
    color: '#fff',
    fontWeight: '600',
    fontSize: 13,
  },

  card: {
    backgroundColor: '#fff',
    padding: 15,
    borderRadius: 10,
    marginBottom: 12,
    elevation: 2,
  },

  unreadCard: {
    borderLeftWidth: 4,
    borderLeftColor: '#3498db',
  },

  title: {
    fontSize: 16,
    fontWeight: 'bold',
  },

  message: {
    marginTop: 5,
    color: '#555',
  },

  date: {
    marginTop: 8,
    fontSize: 12,
    color: '#888',
  },

  unreadDot: {
    position: 'absolute',
    right: 10,
    top: 10,
    width: 10,
    height: 10,
    borderRadius: 5,
    backgroundColor: '#3498db',
  },

  markReadBtn: {
    alignSelf: 'flex-start',
    marginTop: 10,
    backgroundColor: '#3498db',
    paddingHorizontal: 12,
    paddingVertical: 6,
    borderRadius: 6,
  },

  markReadText: {
    color: '#fff',
    fontSize: 12,
    fontWeight: '600',
  },

  center: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
  },

  empty: {
    padding: 20,
    alignItems: 'center',
  },
});