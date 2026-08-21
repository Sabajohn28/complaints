import React, { useEffect, useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  RefreshControl,
  ActivityIndicator,
  TouchableOpacity,
} from 'react-native';

import { useNavigation } from '@react-navigation/native';
import AppHeader from '../components/AppHeader';
import { getUserData } from '../../storage/auth';
import { API_BASE } from '../../config/api';

const BASE_URL = `${API_BASE}/my_complaints.php`;
export default function MyComplaintsScreen() {
  const navigation = useNavigation<any>();

  const [complaints, setComplaints] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);

  // TODO: Replace with logged-in user ID from AppContext
  const fetchComplaints = async () => {
  try {
    setLoading(true);

    const user = await getUserData();
    console.log("STORED USER FROM STORAGE:");
     console.log(user);

    if (!user) {
      console.log("No logged in user");
      setComplaints([]);
      return;
    }

    const userId = user.user_id || user.id;

    console.log("Logged User:", user);
    console.log("User ID:", userId);

    const response = await fetch(
      `${BASE_URL}?user_id=${userId}`
    );

    const text = await response.text();

    console.log("MY COMPLAINTS RAW:");
    console.log(text);

    let json;

    try {
      json = JSON.parse(text);
    } catch (err) {
      console.log("JSON ERROR:", err);
      setComplaints([]);
      return;
    }

    console.log("MY COMPLAINTS JSON:", json);

    if (json.success) {
      setComplaints(json.data || []);
    } else {
      setComplaints([]);
    }

  } catch (error) {
    console.log("Fetch Error:", error);
    setComplaints([]);
  } finally {
    setLoading(false);
    setRefreshing(false);
  }
};

  useEffect(() => {
    fetchComplaints();
  }, []);

  const onRefresh = () => {
    setRefreshing(true);
    fetchComplaints();
  };

  // Dashboard Statistics
  const stats = {
    total: complaints.length,

    pending: complaints.filter(
      c => (c.status || '').toLowerCase() === 'pending'
    ).length,

    in_review: complaints.filter(
      c => (c.status || '').toLowerCase() === 'in_review'
    ).length,

    resolved: complaints.filter(
      c => (c.status || '').toLowerCase() === 'resolved'
    ).length,
  };

  const getStatusColor = (status: string) => {
    switch ((status || '').toLowerCase()) {
      case 'pending':
        return '#f39c12';

      case 'resolved':
        return '#2ecc71';

      case 'in_review':
        return '#3498db';

      case 'rejected':
        return '#e74c3c';

      default:
        return '#7f8c8d';
    }
  };

  const styles = StyleSheet.create({
    container: {
      flex: 1,
      backgroundColor: '#f4f6f9',
    },

    content: {
      padding: 16,
      paddingBottom: 30,
    },

    loadingContainer: {
      flex: 1,
      justifyContent: 'center',
      alignItems: 'center',
    },

    header: {
      marginBottom: 20,
    },

    pageTitle: {
      fontSize: 26,
      fontWeight: '700',
      color: '#1f2937',
    },

    pageSubtitle: {
      fontSize: 14,
      color: '#6b7280',
      marginTop: 4,
    },

    /* Statistics */

    statsContainer: {
      flexDirection: 'row',
      gap: 8,
      marginBottom: 24,
    },

    statCard: {
      flex: 1,
      borderRadius: 10,
      paddingVertical: 12,
      paddingHorizontal: 8,
      elevation: 2,
    },

    statTitle: {
      color: '#fff',
      fontSize: 11,
    },

    statValue: {
      color: '#fff',
      fontSize: 20,
      fontWeight: 'bold',
      marginTop: 4,
    },

    /* Section */

    sectionTitle: {
      fontSize: 18,
      fontWeight: '700',
      color: '#1f2937',
      marginBottom: 12,
    },

    /* Complaint Card */

    card: {
      backgroundColor: '#fff',
      borderRadius: 14,
      padding: 16,
      marginBottom: 14,
      elevation: 3,
    },

    complaintTitle: {
      fontSize: 18,
      fontWeight: '700',
      color: '#1f2937',
    },

    tracking: {
      marginTop: 10,
      fontSize: 13,
      color: '#6b7280',
    },

    category: {
      marginTop: 4,
      fontSize: 13,
      color: '#6b7280',
    },

    date: {
      marginTop: 4,
      fontSize: 12,
      color: '#9ca3af',
    },

    /* Bottom Row */

    bottomRow: {
      marginTop: 18,
      flexDirection: 'row',
      justifyContent: 'space-between',
      alignItems: 'center',
    },

    statusBadge: {
      paddingHorizontal: 12,
      paddingVertical: 6,
      borderRadius: 30,
    },

    statusText: {
      color: '#fff',
      fontWeight: '600',
      fontSize: 12,
      textTransform: 'capitalize',
    },

    /* View Button */

    viewButton: {
      backgroundColor: '#2563eb',
      paddingHorizontal: 18,
      paddingVertical: 8,
      borderRadius: 8,
      elevation: 2,
    },

    viewButtonText: {
      color: '#fff',
      fontWeight: '600',
      fontSize: 13,
    },

    /* Empty */

    emptyCard: {
      backgroundColor: '#fff',
      borderRadius: 12,
      padding: 30,
      alignItems: 'center',
      elevation: 2,
    },

    emptyText: {
      color: '#6b7280',
      fontSize: 15,
      textAlign: 'center',
    },
  });

  const StatCard = ({
    title,
    value,
    color,
  }: {
    title: string;
    value: number;
    color: string;
  }) => (
    <View
      style={[
        styles.statCard,
        {
          backgroundColor: color,
        },
      ]}
    >
      <Text style={styles.statTitle}>
        {title}
      </Text>

      <Text style={styles.statValue}>
        {value}
      </Text>
    </View>
  );

  const ComplaintCard = ({ item }: any) => (
    <View style={styles.card}>
      {/* Complaint Title */}
      <Text style={styles.complaintTitle}>
        {item.title}
      </Text>

      {/* Tracking */}
      <Text style={styles.tracking}>
        Tracking ID: {item.tracking_id}
      </Text>

      {/* Category */}
      <Text style={styles.category}>
        Category: {item.category_name}
      </Text>

      {/* Date */}
      <Text style={styles.date}>
        Submitted:{' '}
        {new Date(
          item.created_at
        ).toLocaleDateString()}
      </Text>

      {/* Bottom Row */}
      <View style={styles.bottomRow}>
        <View
          style={[
            styles.statusBadge,
            {
              backgroundColor:
                getStatusColor(item.status),
            },
          ]}
        >
          <Text style={styles.statusText}>
            {item.status}
          </Text>
        </View>

        <TouchableOpacity
          style={styles.viewButton}
          onPress={() =>
            navigation.navigate(
              'ComplaintDetail',
              {
                complaint: item,
              }
            )
          }
        >
          <Text style={styles.viewButtonText}>
            View
          </Text>
        </TouchableOpacity>
      </View>
    </View>
  );

  if (loading) {
    return (
      <View style={styles.loadingContainer}>
        <ActivityIndicator
          size="large"
          color="#3498db"
        />

        <Text style={{ marginTop: 10 }}>
          Loading complaints...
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
      showsVerticalScrollIndicator={false}
    >
      {/* Header */}
      <View style={styles.header}>
        <Text style={styles.pageTitle}>
          My Complaints
        </Text>

        <Text style={styles.pageSubtitle}>
          Track and manage your submitted
          complaints
        </Text>
      </View>

      {/* Statistics */}
      <View style={styles.statsContainer}>
        <StatCard
          title="Total"
          value={stats.total}
          color="#3498db"
        />

        <StatCard
          title="Pending"
          value={stats.pending}
          color="#f39c12"
        />

        <StatCard
          title="Review"
          value={stats.in_review}
          color="#1abc9c"
        />

        <StatCard
          title="Resolved"
          value={stats.resolved}
          color="#2ecc71"
        />
      </View>

      {/* Complaints */}
      <Text style={styles.sectionTitle}>
        All Complaints
      </Text>

      {complaints.length === 0 ? (
        <View style={styles.emptyCard}>
          <Text style={styles.emptyText}>
            You haven't submitted any
            complaints yet.
          </Text>
        </View>
      ) : (
        complaints.map(item => (
          <ComplaintCard
            key={item.id}
            item={item}
          />
        ))
      )}
    </ScrollView>
  </View>
);
}