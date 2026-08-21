import React from 'react';
import {
  View,
  Text,
  StyleSheet,
  TouchableOpacity,
} from 'react-native';
import { MaterialIcons } from '@expo/vector-icons';

interface RecentComplaintCardProps {
  title?: string;
  category?: string;
  date?: string;
  status?: string;
  onPress?: () => void;
}

export default function RecentComplaintCard({
  title,
  category,
  date,
  status,
  onPress,
}: RecentComplaintCardProps) {

  // 🔥 Normalize status from API (very important)
  const normalizeStatus = (value?: string) => {
    switch ((value || '').toLowerCase()) {
      case 'pending':
        return 'Pending';
      case 'in_progress':
      case 'in progress':
        return 'In Progress';
      case 'resolved':
        return 'Resolved';
      case 'rejected':
        return 'Rejected';
      default:
        return 'Pending';
    }
  };

  const formattedStatus = normalizeStatus(status);

  const getStatusColor = () => {
    switch (formattedStatus) {
      case 'Pending':
        return '#F59E0B';
      case 'In Progress':
        return '#3B82F6';
      case 'Resolved':
        return '#10B981';
      case 'Rejected':
        return '#EF4444';
      default:
        return '#9CA3AF';
    }
  };

  const getStatusIcon = () => {
    switch (formattedStatus) {
      case 'Pending':
        return 'schedule';
      case 'In Progress':
        return 'autorenew';
      case 'Resolved':
        return 'check-circle';
      case 'Rejected':
        return 'cancel';
      default:
        return 'help';
    }
  };

  return (
    <TouchableOpacity
      style={styles.card}
      activeOpacity={0.85}
      onPress={() => onPress?.()} // ✅ SAFE CALL
    >
      {/* LEFT SECTION */}
      <View style={styles.leftSection}>
        <Text style={styles.title}>
          {title || 'No title'}
        </Text>

        <Text style={styles.category}>
          {category || 'General'}
        </Text>

        <Text style={styles.date}>
          Submitted: {date || 'N/A'}
        </Text>
      </View>

      {/* RIGHT SECTION */}
      <View style={styles.rightSection}>
        <View
          style={[
            styles.statusBadge,
            { backgroundColor: getStatusColor() + '20' },
          ]}
        >
          <MaterialIcons
            name={getStatusIcon()}
            size={18}
            color={getStatusColor()}
          />

          <Text
            style={[
              styles.statusText,
              { color: getStatusColor() },
            ]}
          >
            {formattedStatus}
          </Text>
        </View>

        <MaterialIcons
          name="keyboard-arrow-right"
          size={28}
          color="#9CA3AF"
        />
      </View>
    </TouchableOpacity>
  );
}

/* 🎨 STYLES */
const styles = StyleSheet.create({
  card: {
    backgroundColor: '#FFFFFF',
    borderRadius: 16,
    padding: 16,
    marginBottom: 14,
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',

    elevation: 3,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.08,
    shadowRadius: 6,
  },

  leftSection: {
    flex: 1,
    paddingRight: 10,
  },

  title: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#1F2937',
  },

  category: {
    marginTop: 4,
    fontSize: 13,
    color: '#6B7280',
  },

  date: {
    marginTop: 6,
    fontSize: 12,
    color: '#9CA3AF',
  },

  rightSection: {
    alignItems: 'flex-end',
    justifyContent: 'space-between',
  },

  statusBadge: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 10,
    paddingVertical: 5,
    borderRadius: 20,
    marginBottom: 8,
  },

  statusText: {
    marginLeft: 5,
    fontWeight: '600',
    fontSize: 12,
  },
});