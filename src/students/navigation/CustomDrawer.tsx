import React from 'react';
import {
  View,
  Text,
  StyleSheet,
  Image,
  TouchableOpacity,
  Switch,
} from 'react-native';

import {
  DrawerContentScrollView,
  DrawerItemList,
} from '@react-navigation/drawer';

import { useApp } from '../../context/AppContext';
import { removeUserData } from '../../storage/auth';
import { UPLOADS_BASE } from '../../services/api';

export default function CustomDrawer(props: any) {
  const { user, darkMode, toggleDarkMode } = useApp();

  const profileImage = user?.profile_picture
    ? `${UPLOADS_BASE}/${user.profile_picture}`
    : `https://ui-avatars.com/api/?name=${encodeURIComponent(
        user?.full_name || 'Student'
      )}`;

  return (
    <View style={[styles.container, darkMode && styles.dark]}>

      <DrawerContentScrollView {...props}>

        {/* ================= PROFILE ================= */}
        <View style={styles.header}>
          <Image source={{ uri: profileImage }} style={styles.avatar} />

          <Text style={styles.name}>
            {user?.full_name || 'Student'}
          </Text>

          {/* ✅ FIXED REG NO */}
          <Text style={styles.reg}>
            {user?.registration_number || 'No Registration Number'}
          </Text>
        </View>

        {/* ================= DARK MODE (BOTTOM OF PROFILE) ================= */}
        <View style={styles.darkRow}>
          <Text style={styles.darkText}>Dark Mode</Text>

          <Switch
            value={darkMode}
            onValueChange={toggleDarkMode}
          />
        </View>

        {/* ================= MENU ================= */}
        <DrawerItemList {...props} />

      </DrawerContentScrollView>

      {/* ================= LOGOUT ================= */}
      <TouchableOpacity
        style={styles.logout}
        onPress={async () => {
          await removeUserData();
          props.navigation.replace('Login');
        }}
      >
        <Text style={{ color: '#fff', fontWeight: 'bold' }}>
          Logout
        </Text>
      </TouchableOpacity>

    </View>
  );
}

/* ================= STYLES ================= */
const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#fff' },

  dark: { backgroundColor: '#121212' },

  header: {
    padding: 20,
    alignItems: 'center',
    borderBottomWidth: 1,
    borderColor: '#eee',
  },

  avatar: {
    width: 80,
    height: 80,
    borderRadius: 40,
    marginBottom: 10,
  },

  name: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#003366',
  },

  reg: {
    fontSize: 13,
    color: '#666',
    marginTop: 3,
  },

  darkRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    padding: 15,
    borderBottomWidth: 1,
    borderColor: '#eee',
  },

  darkText: {
    fontSize: 15,
    fontWeight: '600',
  },

  logout: {
    backgroundColor: '#d9534f',
    padding: 15,
    alignItems: 'center',
  },
});
