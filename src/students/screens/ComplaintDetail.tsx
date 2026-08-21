import React from 'react';
import { View, Text, StyleSheet, ScrollView } from 'react-native';

export default function ComplaintDetailScreen({ route }: any) {
  const { complaint } = route.params;

  return (
    <ScrollView style={styles.container}>
      <Text style={styles.title}>{complaint.title}</Text>

      <Text style={styles.label}>Tracking ID</Text>
      <Text>{complaint.tracking_id}</Text>

      <Text style={styles.label}>Category</Text>
      <Text>{complaint.category_name}</Text>

      <Text style={styles.label}>Status</Text>
      <Text style={styles.status}>
        {complaint.status}
      </Text>

      <Text style={styles.label}>Urgency</Text>
      <Text>{complaint.urgency}</Text>

      <Text style={styles.label}>Submitted At</Text>
      <Text>
        {new Date(complaint.created_at).toDateString()}
      </Text>
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, padding: 15 },

  title: {
    fontSize: 20,
    fontWeight: 'bold',
    marginBottom: 15,
  },

  label: {
    marginTop: 15,
    fontWeight: 'bold',
    color: '#555',
  },

  status: {
    color: '#3498db',
    fontWeight: 'bold',
    textTransform: 'capitalize',
  },
});