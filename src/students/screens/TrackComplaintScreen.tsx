import React, { useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  TextInput,
  TouchableOpacity,
  ActivityIndicator,
} from 'react-native';

import AppHeader from '../components/AppHeader';

import { API_BASE } from '../../config/api';

const BASE_URL = `${API_BASE}/tracking.php`;

export default function ComplaintDetailScreen() {
  const [trackingId, setTrackingId] = useState('');
  const [complaint, setComplaint] = useState<any>(null);
  const [history, setHistory] = useState<any[]>([]);
  const [loading, setLoading] = useState(false);

  // 🔍 FETCH TRACKING DATA (PRODUCTION FIXED)
  const fetchComplaint = async () => {
    if (!trackingId.trim()) return;

    setLoading(true);

    try {
      const res = await fetch(
        `${BASE_URL}?tracking_id=${trackingId}`
      );

      const json = await res.json();

      console.log('Track API:', json);

      if (json.success) {
        setComplaint(json.complaint || null);
        setHistory(json.timeline || []);
      } else {
        setComplaint(null);
        setHistory([]);
      }
    } catch (error) {
      console.log('Tracking error:', error);
      setComplaint(null);
      setHistory([]);
    } finally {
      setLoading(false);
    }
  };

  // 🎨 STATUS COLORS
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

  return (
    <View style={styles.container}>
      <AppHeader />

      <ScrollView contentContainerStyle={styles.content}>
        {/* TITLE */}
        <Text style={styles.title}>
          Track Complaint
        </Text>

        {/* SEARCH */}
        <View style={styles.searchBox}>
          <TextInput
            placeholder="Enter Tracking ID (e.g 127A2509-3501)"
            value={trackingId}
            onChangeText={setTrackingId}
            style={styles.input}
          />

          <TouchableOpacity
            style={styles.button}
            onPress={fetchComplaint}
          >
            <Text style={styles.buttonText}>
              Track
            </Text>
          </TouchableOpacity>
        </View>

        {/* LOADING */}
        {loading && (
          <ActivityIndicator
            size="large"
            color="#3498db"
            style={{ marginTop: 20 }}
          />
        )}

        {/* CURRENT STATUS CARD */}
        {complaint && (
          <View style={styles.card}>
            <Text style={styles.complaintTitle}>
              {complaint.title}
            </Text>

            <Text style={styles.text}>
              Tracking ID: {complaint.tracking_id}
            </Text>

            <View
              style={[
                styles.badge,
                {
                  backgroundColor: getStatusColor(
                    complaint.status
                  ),
                },
              ]}
            >
              <Text style={styles.badgeText}>
                {complaint.status}
              </Text>
            </View>

            <Text style={styles.notes}>
              {complaint.notes}
            </Text>

            <Text style={styles.date}>
              {new Date(
                complaint.created_at
              ).toLocaleString()}
            </Text>
          </View>
        )}

        {/* TIMELINE */}
        {history.length > 0 && (
          <View style={styles.timelineCard}>
            <Text style={styles.sectionTitle}>
              Tracking Timeline
            </Text>

            {history.map((item, index) => (
              <View
                key={index}
                style={styles.timelineItem}
              >
                <View style={styles.dot} />

                <View style={{ flex: 1 }}>
                  <Text style={styles.statusText}>
                    {item.status}
                  </Text>

                  <Text style={styles.timelineDate}>
                    {item.notes}
                  </Text>

                  <Text style={styles.timelineDate}>
                    {new Date(
                      item.created_at
                    ).toLocaleString()}
                  </Text>

                  {item.changed_by_name && (
                    <Text style={styles.by}>
                      by {item.changed_by_name}
                    </Text>
                  )}
                </View>
              </View>
            ))}
          </View>
        )}

        {/* EMPTY STATE */}
        {!loading &&
          trackingId !== '' &&
          history.length === 0 && (
            <Text style={styles.empty}>
              No tracking data found
            </Text>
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
    paddingBottom: 40,
  },

  title: {
    fontSize: 22,
    fontWeight: 'bold',
    marginBottom: 15,
  },

  searchBox: {
    flexDirection: 'row',
    marginBottom: 20,
  },

  input: {
    flex: 1,
    backgroundColor: '#fff',
    padding: 12,
    borderRadius: 8,
    marginRight: 10,
  },

  button: {
    backgroundColor: '#3498db',
    paddingHorizontal: 15,
    justifyContent: 'center',
    borderRadius: 8,
  },

  buttonText: {
    color: '#fff',
    fontWeight: 'bold',
  },

  card: {
    backgroundColor: '#fff',
    padding: 15,
    borderRadius: 10,
    marginBottom: 15,
  },

  complaintTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    marginBottom: 5,
  },

  text: {
    color: '#555',
    marginBottom: 5,
  },

  badge: {
    alignSelf: 'flex-start',
    paddingHorizontal: 10,
    paddingVertical: 5,
    borderRadius: 20,
    marginVertical: 8,
  },

  badgeText: {
    color: '#fff',
    fontWeight: 'bold',
  },

  notes: {
    color: '#555',
    marginBottom: 5,
  },

  date: {
    fontSize: 12,
    color: '#888',
  },

  timelineCard: {
    backgroundColor: '#fff',
    padding: 15,
    borderRadius: 10,
  },

  sectionTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    marginBottom: 10,
  },

  timelineItem: {
    flexDirection: 'row',
    marginBottom: 15,
  },

  dot: {
    width: 10,
    height: 10,
    borderRadius: 5,
    backgroundColor: '#3498db',
    marginRight: 10,
    marginTop: 5,
  },

  statusText: {
    fontWeight: 'bold',
    textTransform: 'capitalize',
  },

  timelineDate: {
    fontSize: 12,
    color: '#777',
  },

  by: {
    fontSize: 11,
    color: '#999',
  },

  empty: {
    marginTop: 20,
    textAlign: 'center',
    color: '#999',
  },
});