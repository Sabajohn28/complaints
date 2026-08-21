import Constants from 'expo-constants';
import { Platform } from 'react-native';

// expo-notifications cannot be statically imported in Expo Go on Android
// (SDK 53+): its DevicePushTokenAutoRegistration side-effect throws at
// module load. It only works inside a development/native build.
const isExpoGo =
  Constants.appOwnership === 'expo' || !!Constants.expoGoConfig;

let handlerInitialized = false;

async function getNotificationsModule(): Promise<typeof import('expo-notifications')> {
  const Notifications = await import('expo-notifications');
  if (!handlerInitialized) {
    Notifications.setNotificationHandler({
      handleNotification: async () => ({
        shouldShowAlert: true,
        shouldShowBanner: true,
        shouldShowList: true,
        shouldPlaySound: true,
        shouldSetBadge: false,
      }),
    });
    handlerInitialized = true;
  }
  return Notifications;
}

export async function requestNotificationPermission(): Promise<boolean> {
  if (isExpoGo || Platform.OS === 'web') return false;

  try {
    const Notifications = await getNotificationsModule();
    const { status: existing } = await Notifications.getPermissionsAsync();
    if (existing === 'granted') return true;
    const { status } = await Notifications.requestPermissionsAsync();
    return status === 'granted';
  } catch (e) {
    return false;
  }
}

export async function playNotificationSound(
  title: string,
  body: string
): Promise<void> {
  if (isExpoGo || Platform.OS === 'web') return;

  try {
    const granted = await requestNotificationPermission();
    if (!granted) return;
    const Notifications = await getNotificationsModule();
    await Notifications.scheduleNotificationAsync({
      content: {
        title,
        body,
        sound: true,
      },
      trigger: null,
    });
  } catch (e) {}
}
