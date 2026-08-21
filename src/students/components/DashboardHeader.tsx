import React from 'react';
import { View, Text, StyleSheet, Image, Pressable } from 'react-native';
import { MaterialIcons } from '@expo/vector-icons';
import { ASSETS_BASE } from '../../config/api';

type Props = {
  fullName: string;
  registrationNumber?: string;
  profileImage?: string | null;
  notificationCount?: number;
  onNotificationPress?: () => void;
};

export default function DashboardHeader({
  fullName,
  registrationNumber,
  profileImage,
  notificationCount = 0,
  onNotificationPress,
}: Props) {
  const avatarUri =
    profileImage
      ? `${ASSETS_BASE}/uploads/${profileImage}`
      : `https://ui-avatars.com/api/?name=${encodeURIComponent(fullName)}`;

  return (
    <View style={styles.container}>
      {/* LEFT: Profile Photo */}
      <Image
        source={{ uri: avatarUri }}
        style={styles.profile}
      />

      {/* CENTER: Name + Reg Number */}
      <View style={styles.center}>
        <Text style={styles.name} numberOfLines={1}>
          {fullName}
        </Text>
        <Text style={styles.reg} numberOfLines={1}>
          {registrationNumber}
        </Text>
      </View>

      {/* RIGHT: Notification Bell */}
      <Pressable
        style={styles.bellWrapper}
        onPress={onNotificationPress}
      >
        <MaterialIcons
          name="notifications"
          size={26}
          color="#0d1b4c"
        />

        {notificationCount > 0 && (
          <View style={styles.badge}>
            <Text style={styles.badgeText}>
              {notificationCount > 99 ? '99+' : notificationCount}
            </Text>
          </View>
        )}
      </Pressable>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    width: '100%',
    backgroundColor: '#fff',
    paddingVertical: 14,
    paddingHorizontal: 20,
    flexDirection: 'row',
    alignItems: 'center',

    borderBottomWidth: 1,
    borderBottomColor: '#e5e7eb',

    shadowColor: '#000',
    shadowOpacity: 0.05,
    shadowRadius: 8,
    elevation: 2,

    marginTop: 8,
    marginHorizontal: 12,
    borderRadius: 12,

    gap: 14,
  },

  profile: {
    width: 60,
    height: 60,
    borderRadius: 30,
    borderWidth: 2,
    borderColor: '#005288',
  },

  center: {
    flex: 1,
    minWidth: 0,
  },

  name: {
    fontSize: 17,
    fontWeight: '700',
    color: '#0d1b4c',
  },

  reg: {
    fontSize: 13,
    color: '#6c757d',
    marginTop: 3,
  },

  bellWrapper: {
    position: 'relative',
    padding: 6,
  },

  badge: {
    position: 'absolute',
    top: -2,
    right: -6,
    minWidth: 20,
    height: 20,
    borderRadius: 10,
    backgroundColor: '#ff4d4f',
    justifyContent: 'center',
    alignItems: 'center',
    paddingHorizontal: 5,
  },

  badgeText: {
    color: '#fff',
    fontSize: 11,
    fontWeight: 'bold',
  },
});
