import React, { useState, useEffect, useRef } from 'react';
import {
  View,
  Text,
  StyleSheet,
  TouchableOpacity,
  Image,
  Pressable,
  Modal,
  Dimensions,
} from 'react-native';
import { MaterialIcons } from '@expo/vector-icons';
import {
  DrawerActions,
  useNavigation,
  useRoute,
} from '@react-navigation/native';
import { useApp } from '../../context/AppContext';
import { UPLOADS_BASE } from '../../services/api';
import { API_BASE } from '../../config/api';
import { removeUserData, getUserData } from '../../storage/auth';
import { requestNotificationPermission, playNotificationSound } from '../../utils/notifications';

const MOBILE = 768;
const TABLET = 992;

const NAV_ITEMS = [
  { label: 'Dashboard', screen: 'Dashboard' },
  { label: 'New Complaint', screen: 'New Complaint' },
  { label: 'My Complaints', screen: 'My Complaints' },
  { label: 'Track Complaint', screen: 'Track Complaint' },
  { label: 'Notifications', screen: 'Notifications' },
  { label: 'Profile', screen: 'Profile' },
];

const MORE_ITEMS = [
  { label: 'Track Complaint', screen: 'Track Complaint' },
  { label: 'Notifications', screen: 'Notifications' },
  { label: 'Profile', screen: 'Profile' },
  { label: 'Logout', screen: 'Logout' },
];

type Props = {
  notificationCount?: number;
};

export default function AppHeader({ notificationCount: propCount }: Props) {
  const navigation = useNavigation<any>();
  const route = useRoute();
  const { user } = useApp();
  const { width } = Dimensions.get('window');

  const [moreOpen, setMoreOpen] = useState(false);
  const [userMenuOpen, setUserMenuOpen] = useState(false);
  const [unread, setUnread] = useState(0);
  const [userBtnLayout, setUserBtnLayout] = useState({ x: 0, y: 0, width: 0, height: 0 });
  const prevUnreadRef = useRef(-1);
  const firstPollRef = useRef(true);

  const isMobile = width < MOBILE;
  const isTablet = width >= MOBILE && width < TABLET;
  const isDesktop = width >= TABLET;

  const currentScreen = route.name;
  const notificationCount = propCount ?? unread;

  const profileImage = user?.profile_picture
    ? `${UPLOADS_BASE}/${user.profile_picture}`
    : `https://ui-avatars.com/api/?name=${encodeURIComponent(user?.full_name || 'Student')}`;

  useEffect(() => {
    requestNotificationPermission();
  }, []);

  useEffect(() => {
    if (propCount !== undefined) return;
    fetchUnread();
    const interval = setInterval(fetchUnread, 15000);
    return () => clearInterval(interval);
  }, [user]);

  const fetchUnread = async () => {
    try {
      const u = user || await getUserData();
      if (!u?.user_id) return;
      const res = await fetch(`${API_BASE}/notifications.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ user_id: u.user_id }),
      });
      const json = await res.json();
      if (json.success) {
        const newCount = json.unread_count || 0;

        if (!firstPollRef.current) {
          const prevCount = prevUnreadRef.current;
          if (newCount > prevCount) {
            const latest = json.data?.[0];
            playNotificationSound(
              latest?.title || 'New Notification',
              latest?.message || 'You have a new notification'
            );
          }
        }

        firstPollRef.current = false;
        prevUnreadRef.current = newCount;
        setUnread(newCount);
      }
    } catch (err) {}
  };

  const handleNavigate = (screen: string) => {
    if (screen === 'Logout') {
      removeUserData();
      navigation.replace('Login');
      return;
    }
    navigation.navigate(screen);
  };

  // ===================== MOBILE HEADER =====================
  if (isMobile) {
    return (
      <View style={styles.container}>
        <View style={styles.leftSection}>
          <Image source={require('../../../assets/must-logo.jpg')} style={styles.logo} resizeMode="contain" />
          <Text style={styles.title}>MUST Complaint System</Text>
        </View>
        <TouchableOpacity
          style={styles.menuButton}
          onPress={() => navigation.dispatch(DrawerActions.toggleDrawer())}
          activeOpacity={0.7}
        >
          <MaterialIcons name="menu" size={28} color="#fff" />
        </TouchableOpacity>
      </View>
    );
  }

  // ===================== TABLET HEADER =====================
  if (isTablet) {
    return (
      <>
        <View style={styles.container}>
          <View style={styles.leftSection}>
            <Image source={require('../../../assets/must-logo.jpg')} style={styles.logo} resizeMode="contain" />
            <Text style={styles.title}>MUST Complaint System</Text>
          </View>
          <View style={styles.tabletNav}>
            {['Dashboard', 'My Complaints'].map((screen) => (
              <TouchableOpacity
                key={screen}
                style={[styles.navItem, currentScreen === screen && styles.navItemActive]}
                onPress={() => navigation.navigate(screen)}
              >
                <Text style={[styles.navItemText, currentScreen === screen && styles.navItemTextActive]}>
                  {screen}
                </Text>
                {currentScreen === screen && <View style={styles.activeIndicator} />}
              </TouchableOpacity>
            ))}
            <TouchableOpacity style={styles.moreButton} onPress={() => setMoreOpen(true)}>
              <Text style={styles.moreText}>More</Text>
              <MaterialIcons name="keyboard-arrow-down" size={18} color="#fff" />
            </TouchableOpacity>
          </View>
        </View>

        <Modal visible={moreOpen} transparent animationType="fade" onRequestClose={() => setMoreOpen(false)}>
          <Pressable style={styles.modalBackdrop} onPress={() => setMoreOpen(false)}>
            <View style={[styles.modalDropdown, { top: 60, right: 20 }]}>
              {MORE_ITEMS.map((item) => (
                <Pressable
                  key={item.screen}
                  style={[styles.dropdownItem, item.screen === 'Logout' && styles.dropdownItemDanger]}
                  onPress={() => { setMoreOpen(false); handleNavigate(item.screen); }}
                >
                  <Text style={[styles.dropdownItemText, item.screen === 'Logout' && styles.dropdownItemTextDanger]}>
                    {item.label}
                  </Text>
                </Pressable>
              ))}
            </View>
          </Pressable>
        </Modal>
      </>
    );
  }

  // ===================== DESKTOP HEADER =====================
  return (
    <>
      <View style={styles.desktopContainer}>
        <View style={styles.desktopRow1}>
          <View style={styles.leftSection}>
            <Image source={require('../../../assets/must-logo.jpg')} style={styles.logo} resizeMode="contain" />
            <Text style={styles.title}>MUST Complaint System</Text>
          </View>

          <View style={styles.rightSection}>
            <TouchableOpacity style={styles.bellWrapper} onPress={() => navigation.navigate('Notifications')}>
              <MaterialIcons name="notifications" size={22} color="#fff" />
              {notificationCount > 0 && (
                <View style={styles.badge}>
                  <Text style={styles.badgeText}>{notificationCount > 99 ? '99+' : notificationCount}</Text>
                </View>
              )}
            </TouchableOpacity>

            <TouchableOpacity
              style={styles.userButton}
              onPress={() => {
                setUserBtnLayout({ x: width - 200, y: 52, width: 200, height: 40 });
                setUserMenuOpen(true);
              }}
            >
              <Image source={{ uri: profileImage }} style={styles.avatar} />
              <Text style={styles.userName} numberOfLines={1}>{user?.full_name || 'Student'}</Text>
              <MaterialIcons name="keyboard-arrow-down" size={16} color="rgba(255,255,255,0.8)" />
            </TouchableOpacity>
          </View>
        </View>

        <View style={styles.desktopRow2}>
          {NAV_ITEMS.map((item) => (
            <TouchableOpacity
              key={item.screen}
              style={[styles.desktopNavItem, currentScreen === item.screen && styles.desktopNavItemActive]}
              onPress={() => navigation.navigate(item.screen)}
            >
              <Text style={[styles.desktopNavText, currentScreen === item.screen && styles.desktopNavTextActive]}>
                {item.label}
              </Text>
              {currentScreen === item.screen && <View style={styles.activeIndicator} />}
            </TouchableOpacity>
          ))}
          <TouchableOpacity style={styles.desktopNavItem} onPress={() => handleNavigate('Logout')}>
            <Text style={[styles.desktopNavText, { color: '#ff4d4f' }]}>Logout</Text>
          </TouchableOpacity>
        </View>
      </View>

      <Modal visible={userMenuOpen} transparent animationType="fade" onRequestClose={() => setUserMenuOpen(false)}>
        <Pressable style={styles.modalBackdrop} onPress={() => setUserMenuOpen(false)}>
          <View style={[styles.modalDropdown, { top: 52, right: 16 }]}>
            <Pressable style={styles.dropdownItem} onPress={() => { setUserMenuOpen(false); handleNavigate('Profile'); }}>
              <MaterialIcons name="person" size={18} color="#555" />
              <Text style={styles.dropdownItemText}>Profile</Text>
            </Pressable>
            <Pressable style={styles.dropdownItem} onPress={() => { setUserMenuOpen(false); handleNavigate('Notifications'); }}>
              <MaterialIcons name="notifications" size={18} color="#555" />
              <Text style={styles.dropdownItemText}>Notifications</Text>
            </Pressable>
            <View style={styles.dropdownDivider} />
            <Pressable style={[styles.dropdownItem, styles.dropdownItemDanger]} onPress={() => { setUserMenuOpen(false); handleNavigate('Logout'); }}>
              <MaterialIcons name="logout" size={18} color="#d9534f" />
              <Text style={styles.dropdownItemTextDanger}>Logout</Text>
            </Pressable>
          </View>
        </Pressable>
      </Modal>
    </>
  );
}

const styles = StyleSheet.create({
  container: {
    height: 60,
    backgroundColor: '#005288',
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 15,
    elevation: 6,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.2,
    shadowRadius: 3,
  },

  leftSection: {
    flexDirection: 'row',
    alignItems: 'center',
    flex: 1,
    minWidth: 0,
  },

  logo: { width: 38, height: 38, marginRight: 10, borderRadius: 4 },

  title: { color: '#fff', fontSize: 16, fontWeight: 'bold', flexShrink: 1 },

  menuButton: { padding: 6 },

  rightSection: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
  },

  tabletNav: { flexDirection: 'row', alignItems: 'center' },

  navItem: { paddingHorizontal: 14, paddingVertical: 8, position: 'relative' },

  navItemActive: {},

  navItemText: { color: 'rgba(255,255,255,0.75)', fontSize: 14, fontWeight: '500' },

  navItemTextActive: { color: '#fff', fontWeight: '600' },

  moreButton: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 14,
    paddingVertical: 8,
    gap: 4,
  },

  moreText: { color: '#fff', fontSize: 14, fontWeight: '500' },

  activeIndicator: {
    position: 'absolute',
    bottom: -8,
    left: 14,
    right: 14,
    height: 3,
    borderRadius: 1.5,
    backgroundColor: '#4CAF50',
  },

  /* MODAL DROPDOWN */
  modalBackdrop: {
    flex: 1,
  },

  modalDropdown: {
    position: 'absolute',
    minWidth: 180,
    backgroundColor: '#fff',
    borderRadius: 10,
    paddingVertical: 6,
    elevation: 20,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.25,
    shadowRadius: 10,
  },

  dropdownItem: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
    paddingVertical: 12,
    paddingHorizontal: 16,
  },

  dropdownItemDanger: {},

  dropdownItemText: { fontSize: 14, color: '#333' },

  dropdownItemTextDanger: { fontSize: 14, color: '#d9534f', fontWeight: '600' },

  dropdownDivider: { height: 1, backgroundColor: '#eee', marginVertical: 4 },

  /* DESKTOP */
  desktopContainer: {
    backgroundColor: '#005288',
    elevation: 6,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.2,
    shadowRadius: 3,
  },

  desktopRow1: {
    height: 52,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 20,
  },

  desktopRow2: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingBottom: 0,
    borderTopWidth: 1,
    borderTopColor: 'rgba(255,255,255,0.15)',
  },

  desktopNavItem: { paddingHorizontal: 14, paddingVertical: 10, position: 'relative' },

  desktopNavItemActive: {},

  desktopNavText: { color: 'rgba(255,255,255,0.75)', fontSize: 14, fontWeight: '500' },

  desktopNavTextActive: { color: '#fff', fontWeight: '600' },

  /* BELL */
  bellWrapper: { position: 'relative', padding: 6 },

  badge: {
    position: 'absolute', top: 0, right: -2,
    minWidth: 18, height: 18, borderRadius: 9,
    backgroundColor: '#ff4d4f',
    justifyContent: 'center', alignItems: 'center',
    paddingHorizontal: 4,
  },

  badgeText: { color: '#fff', fontSize: 10, fontWeight: 'bold' },

  /* USER */
  userButton: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },

  avatar: {
    width: 32, height: 32, borderRadius: 16,
    borderWidth: 2, borderColor: 'rgba(255,255,255,0.4)',
  },

  userName: { color: '#fff', fontSize: 13, fontWeight: '500', maxWidth: 120 },
});
