import React from 'react';
import { createDrawerNavigator } from '@react-navigation/drawer';
import { MaterialIcons } from '@expo/vector-icons';

import DashboardScreen from '../screens/DashboardScreen';
import NewComplaintScreen from '../screens/NewComplaintScreen';
import MyComplaintsScreen from '../screens/MyComplaintsScreen';
import TrackComplaintScreen from '../screens/TrackComplaintScreen';
import NotificationsScreen from '../screens/NotificationsScreen';
import ProfileScreen from '../screens/ProfileScreen';
import CustomDrawer from './CustomDrawer';

const Drawer = createDrawerNavigator();

export default function DrawerNavigator() {
  return (
    <Drawer.Navigator
      initialRouteName="Dashboard"
      drawerContent={(props) => <CustomDrawer {...props} />}
      screenOptions={{
        headerShown: false,
        drawerActiveTintColor: '#0056A6',
        drawerInactiveTintColor: '#555',
        drawerLabelStyle: {
          fontSize: 16,
          marginLeft: -10,
        },
        drawerStyle: {
          width: 300,
          backgroundColor: '#fff',
        },
      }}
    >
      <Drawer.Screen
        name="Dashboard"
        component={DashboardScreen}
        options={{
          drawerIcon: ({ color, size }) => (
            <MaterialIcons
              name="dashboard"
              color={color}
              size={size}
            />
          ),
        }}
      />

      <Drawer.Screen
        name="New Complaint"
        component={NewComplaintScreen}
        options={{
          drawerIcon: ({ color, size }) => (
            <MaterialIcons
              name="add-circle-outline"
              color={color}
              size={size}
            />
          ),
        }}
      />

      <Drawer.Screen
        name="My Complaints"
        component={MyComplaintsScreen}
        options={{
          drawerIcon: ({ color, size }) => (
            <MaterialIcons
              name="assignment"
              color={color}
              size={size}
            />
          ),
        }}
      />

      <Drawer.Screen
        name="Track Complaint"
        component={TrackComplaintScreen}
        options={{
          drawerIcon: ({ color, size }) => (
            <MaterialIcons
              name="track-changes"
              color={color}
              size={size}
            />
          ),
        }}
      />

      <Drawer.Screen
        name="Notifications"
        component={NotificationsScreen}
        options={{
          drawerIcon: ({ color, size }) => (
            <MaterialIcons
              name="notifications"
              color={color}
              size={size}
            />
          ),
        }}
      />

      <Drawer.Screen
        name="Profile"
        component={ProfileScreen}
        options={{
          drawerIcon: ({ color, size }) => (
            <MaterialIcons
              name="person"
              color={color}
              size={size}
            />
          ),
        }}
      />
    </Drawer.Navigator>
  );
}
