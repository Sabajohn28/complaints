import React, { useState, useEffect } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  RefreshControl,
  Pressable,
  TouchableOpacity,
} from 'react-native';

import { useNavigation } from '@react-navigation/native';

import AppHeader from '../components/AppHeader';
import DashboardHeader from '../components/DashboardHeader';

import { API_BASE } from '../../config/api';
import { getUserData } from '../../storage/auth';

const BASE_URL = API_BASE;

const STATUS_COLORS: Record<string, string> = {
  pending: '#f39c12',
  assigned: '#3498db',
  in_progress: '#9b59b6',
  resolved: '#2ecc71',
  rejected: '#e74c3c',
};

export default function DashboardScreen() {
  const navigation = useNavigation<any>();

  const [user, setUser] = useState<any>(null);
  const [stats, setStats] = useState({ total: 0, pending: 0, in_progress: 0, resolved: 0 });
  const [notifications, setNotifications] = useState(0);
  const [complaints, setComplaints] = useState<any[]>([]);
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    init();
  }, []);

  const init = async () => {
    const u = await getUserData();
    console.log('Dashboard user:', JSON.stringify(u));
    if (!u) return;
    setUser(u);
    loadData(u);
    loadNotifications(u);

    const interval = setInterval(() => {
      loadData(u);
      loadNotifications(u);
    }, 15000);

    return () => clearInterval(interval);
  };

  const loadData = async (u: any) => {
    if (!u?.user_id) return;
    try {
      setLoading(true);

      const dashUrl = `${BASE_URL}/dashboard.php?user_id=${u.user_id}`;
      const complaintsUrl = `${BASE_URL}/my_complaints.php?user_id=${u.user_id}`;

      console.log('Dashboard URL:', dashUrl);

      const [dashRes, complaintsRes] = await Promise.all([
        fetch(dashUrl),
        fetch(complaintsUrl),
      ]);

      const dashText = await dashRes.text();
      console.log('Dashboard raw:', dashText);
      const dashJson = JSON.parse(dashText);

      if (dashJson.success && dashJson.data) {
        setStats({
          total: parseInt(dashJson.data.total, 10) || 0,
          pending: parseInt(dashJson.data.pending, 10) || 0,
          in_progress: parseInt(dashJson.data.in_progress, 10) || 0,
          resolved: parseInt(dashJson.data.resolved, 10) || 0,
        });
      }

      const complaintsText = await complaintsRes.text();
      console.log('Complaints raw:', complaintsText);
      const complaintsJson = JSON.parse(complaintsText);

      if (complaintsJson.success && Array.isArray(complaintsJson.data)) {
        setComplaints(complaintsJson.data.slice(0, 3));
      }
    } catch (err: any) {
      console.log('Dashboard error:', err?.message || err);
    } finally {
      setLoading(false);
    }
  };

  const loadNotifications = async (u: any) => {
    if (!u?.user_id) return;
    try {
      const res = await fetch(`${BASE_URL}/notifications.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ user_id: u.user_id }),
      });
      const json = await res.json();
      if (json.success) {
        setNotifications(json.unread_count || 0);
      }
    } catch (err) {
      console.log('Notification error:', err);
    }
  };

  const onRefresh = async () => {
    if (!user) {
      const u = await getUserData();
      if (u) {
        setUser(u);
        await loadData(u);
        await loadNotifications(u);
      }
    } else {
      await loadData(user);
      await loadNotifications(user);
    }
  };

  return (
    <View style={styles.container}>
      <AppHeader notificationCount={notifications} />

      <ScrollView
        refreshControl={
          <RefreshControl refreshing={loading} onRefresh={onRefresh} />
        }
      >
        <DashboardHeader
          fullName={user?.full_name || 'Student'}
          registrationNumber={user?.registration_number || 'No Reg Number'}
          profileImage={user?.profile_picture}
          notificationCount={notifications}
          onNotificationPress={() => navigation.navigate('Notifications')}
        />

        {/* STAT CARDS — 1 row */}
        <View style={styles.statsRow}>
          <View style={[styles.statCard, { backgroundColor: '#e8f4fd' }]}>
            <Text style={[styles.statValue, { color: '#005288' }]}>{stats.total}</Text>
            <Text style={styles.statLabel}>Total</Text>
          </View>
          <View style={[styles.statCard, { backgroundColor: '#fef5e7' }]}>
            <Text style={[styles.statValue, { color: '#f39c12' }]}>{stats.pending}</Text>
            <Text style={styles.statLabel}>Pending</Text>
          </View>
          <View style={[styles.statCard, { backgroundColor: '#f4ecf7' }]}>
            <Text style={[styles.statValue, { color: '#9b59b6' }]}>{stats.in_progress}</Text>
            <Text style={styles.statLabel}>In Progress</Text>
          </View>
          <View style={[styles.statCard, { backgroundColor: '#eafaf1' }]}>
            <Text style={[styles.statValue, { color: '#2ecc71' }]}>{stats.resolved}</Text>
            <Text style={styles.statLabel}>Resolved</Text>
          </View>
        </View>

        {/* RECENT COMPLAINTS */}
        <View style={styles.section}>
          <View style={styles.sectionHeader}>
            <Text style={styles.sectionTitle}>Recent Complaints</Text>
            <TouchableOpacity onPress={() => navigation.navigate('My Complaints')}>
              <Text style={styles.viewAll}>View All</Text>
            </TouchableOpacity>
          </View>

          {complaints.length === 0 ? (
            <View style={styles.emptyCard}>
              <Text style={styles.emptyText}>No recent complaints found.</Text>
            </View>
          ) : (
            complaints.map((item) => (
              <TouchableOpacity key={item.id} style={styles.complaintCard} onPress={() => navigation.navigate('My Complaints')}>
                <View style={styles.complaintRow}>
                  <View style={{ flex: 1 }}>
                    <Text style={styles.complaintTitle} numberOfLines={1}>{item.title}</Text>
                    <Text style={styles.complaintMeta}>
                      {item.category_name || 'General'} • {item.tracking_id}
                    </Text>
                  </View>
                  <View style={[styles.statusBadge, { backgroundColor: STATUS_COLORS[item.status] || '#999' }]}>
                    <Text style={styles.statusText}>{item.status?.replace('_', ' ')}</Text>
                  </View>
                </View>
                <Text style={styles.complaintDate}>{item.created_at}</Text>
              </TouchableOpacity>
            ))
          )}
        </View>

        {/* QUICK ACTIONS */}
        <View style={styles.section}>
          <Text style={styles.sectionTitle}>Quick Actions</Text>
          <View style={styles.actionsGrid}>
            <QuickActionCard title="New Complaint" color="#4CAF50" onPress={() => navigation.navigate('New Complaint')} />
            <QuickActionCard title="Track Status" color="#2196F3" onPress={() => navigation.navigate('Track Complaint')} />
            <QuickActionCard title="History" color="#FF9800" onPress={() => navigation.navigate('My Complaints')} />
          </View>
        </View>

        <View style={{ height: 30 }} />
      </ScrollView>
    </View>
  );
}

function QuickActionCard({ title, color, onPress }: any) {
  return (
    <Pressable style={[styles.quickActionCard, { backgroundColor: color }]} onPress={onPress}>
      <Text style={styles.quickActionTitle}>{title}</Text>
    </Pressable>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#F4F6F9' },

  statsRow: {
    flexDirection: 'row',
    paddingHorizontal: 10,
    marginTop: 10,
    gap: 6,
  },

  statCard: {
    flex: 1,
    borderRadius: 10,
    paddingVertical: 12,
    paddingHorizontal: 4,
    alignItems: 'center',
    elevation: 2,
  },

  statValue: {
    fontSize: 22,
    fontWeight: 'bold',
  },

  statLabel: {
    fontSize: 10,
    color: '#666',
    fontWeight: '500',
    marginTop: 2,
    textAlign: 'center',
  },

  section: {
    paddingHorizontal: 15,
    marginTop: 18,
  },

  sectionHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 10,
  },

  sectionTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#003366',
  },

  viewAll: {
    fontSize: 13,
    color: '#0056A6',
    fontWeight: '600',
  },

  actionsGrid: {
    flexDirection: 'row',
    gap: 8,
  },

  quickActionCard: {
    flex: 1,
    borderRadius: 12,
    paddingVertical: 16,
    alignItems: 'center',
    elevation: 2,
  },

  quickActionTitle: {
    color: '#fff',
    fontWeight: 'bold',
    fontSize: 11,
  },

  complaintCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 12,
    marginBottom: 10,
    elevation: 2,
  },

  complaintRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },

  complaintTitle: {
    fontSize: 14,
    fontWeight: '600',
    color: '#1a1a2e',
  },

  complaintMeta: {
    fontSize: 11,
    color: '#888',
    marginTop: 2,
  },

  statusBadge: {
    paddingHorizontal: 7,
    paddingVertical: 3,
    borderRadius: 8,
  },

  statusText: {
    color: '#fff',
    fontSize: 9,
    fontWeight: '600',
    textTransform: 'capitalize',
  },

  complaintDate: {
    fontSize: 10,
    color: '#aaa',
    marginTop: 6,
  },

  emptyCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 24,
    alignItems: 'center',
    elevation: 1,
  },

  emptyText: {
    color: '#999',
    fontStyle: 'italic',
    fontSize: 13,
  },
});
