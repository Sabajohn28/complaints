import React, { useState, useEffect, useRef } from 'react';
import {
  View,
  Text,
  TextInput,
  TouchableOpacity,
  StyleSheet,
  Image,
  Alert,
  ActivityIndicator,
  Animated,
  KeyboardAvoidingView,
  Platform,
  ScrollView,
  Vibration,
  Dimensions,
  useWindowDimensions,
} from 'react-native';
import * as LocalAuthentication from 'expo-local-authentication';
import AsyncStorage from '@react-native-async-storage/async-storage';
import Icon from 'react-native-vector-icons/Ionicons';
import MaterialIcon from 'react-native-vector-icons/MaterialCommunityIcons';

import { storeUserData, getUserData } from '../../storage/auth';
import { API_BASE } from '../../config/api';
import { useApp } from '../../context/AppContext';

const API_URL = `${API_BASE}/login.php`;

export default function LoginScreen({ navigation }: any) {
  const [login, setLogin] = useState('');
  const [password, setPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);
  const [loading, setLoading] = useState(false);
  const [rememberMe, setRememberMe] = useState(false);
  const [biometricAvailable, setBiometricAvailable] = useState(false);
  const { setUser } = useApp();
  const { width, height } = useWindowDimensions();

  // Determine layout based on screen size and orientation
  const isLandscape = width > height;
  const isTablet = width >= 768;
  const isDesktop = width >= 1024;
  const isLargeScreen = width >= 768;

  // Animation values
  const fadeAnim = useRef(new Animated.Value(0)).current;
  const slideAnim = useRef(new Animated.Value(30)).current;
  const buttonScale = useRef(new Animated.Value(1)).current;
  const shakeAnim = useRef(new Animated.Value(0)).current;

  // Load saved credentials
  useEffect(() => {
    loadSavedCredentials();
    checkBiometricAvailability();

    // Entrance animation
    Animated.parallel([
      Animated.timing(fadeAnim, {
        toValue: 1,
        duration: 800,
        useNativeDriver: true,
      }),
      Animated.timing(slideAnim, {
        toValue: 0,
        duration: 600,
        useNativeDriver: true,
      }),
    ]).start();
  }, []);

  const loadSavedCredentials = async () => {
    try {
      const saved = await AsyncStorage.getItem('remembered_credentials');
      if (saved) {
        const { login: savedLogin, password: savedPassword } = JSON.parse(saved);
        setLogin(savedLogin);
        setPassword(savedPassword);
        setRememberMe(true);
      }
    } catch (error) {
      console.log('Error loading saved credentials:', error);
    }
  };

  const checkBiometricAvailability = async () => {
    try {
      const compatible = await LocalAuthentication.hasHardwareAsync();
      const enrolled = await LocalAuthentication.isEnrolledAsync();
      setBiometricAvailable(compatible && enrolled);
    } catch (error) {
      console.log('Biometric check error:', error);
    }
  };

  const handleBiometricLogin = async () => {
    try {
      const result = await LocalAuthentication.authenticateAsync({
        promptMessage: 'Authenticate to login',
        fallbackLabel: 'Use password',
        cancelLabel: 'Cancel',
        disableDeviceFallback: false,
      });

      if (result.success) {
        const saved = await AsyncStorage.getItem('remembered_credentials');
        if (saved) {
          const { login: savedLogin, password: savedPassword } = JSON.parse(saved);
          setLogin(savedLogin);
          setPassword(savedPassword);
          handleLogin(savedLogin, savedPassword);
        } else {
          Alert.alert('No Saved Credentials', 'Please login with password first and enable "Remember Me"');
        }
      }
    } catch (error) {
      console.log('Biometric error:', error);
    }
  };

  const handleLogin = async (loginValue?: string, passwordValue?: string) => {
    const finalLogin = loginValue || login;
    const finalPassword = passwordValue || password;

    if (!finalLogin.trim() || !finalPassword.trim()) {
      shakeInput();
      Alert.alert('Error', 'Please fill all fields');
      return;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const isEmail = emailRegex.test(finalLogin.trim());
    if (!isEmail && !/^[A-Z0-9]{8,}$/i.test(finalLogin.trim())) {
      Alert.alert('Invalid Input', 'Please enter a valid email or registration number');
      return;
    }

    try {
      setLoading(true);
      animateButton(true);

      const response = await fetch(API_URL, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          login: finalLogin.trim(),
          password: finalPassword.trim(),
        }),
      });

      const text = await response.text();
      const data = JSON.parse(text);

      if (data.success) {
        await storeUserData({
          user_id: data.user.id,
          full_name: data.user.full_name,
          email: data.user.email,
          registration_number: data.user.registration_number,
          role: data.user.role_name,
          profile_picture: data.user.profile_picture,
        });

        if (rememberMe) {
          await AsyncStorage.setItem(
            'remembered_credentials',
            JSON.stringify({
              login: finalLogin.trim(),
              password: finalPassword.trim(),
            })
          );
        } else {
          await AsyncStorage.removeItem('remembered_credentials');
        }

        setUser(data.user);
        navigation.replace('Main');
        return;
      }

      if (data.status === 'email_not_verified') {
        Alert.alert(
          'Email Verification Required',
          data.message,
          [
            {
              text: 'Verify Now',
              onPress: () =>
                navigation.navigate('VerifyEmail', {
                  email: data.email,
                }),
            },
            { text: 'Cancel', style: 'cancel' },
          ]
        );
        return;
      }

      Alert.alert('Login Failed', data.message || 'Invalid credentials');
      shakeInput();
    } catch (error) {
      Alert.alert('Network Error', 'Unable to connect to server. Please check your connection.');
      console.error('Login error:', error);
    } finally {
      setLoading(false);
      animateButton(false);
    }
  };

  const shakeInput = () => {
    Vibration.vibrate(50);
    Animated.sequence([
      Animated.timing(shakeAnim, {
        toValue: 10,
        duration: 100,
        useNativeDriver: true,
      }),
      Animated.timing(shakeAnim, {
        toValue: -10,
        duration: 100,
        useNativeDriver: true,
      }),
      Animated.timing(shakeAnim, {
        toValue: 10,
        duration: 100,
        useNativeDriver: true,
      }),
      Animated.timing(shakeAnim, {
        toValue: 0,
        duration: 100,
        useNativeDriver: true,
      }),
    ]).start();
  };

  const animateButton = (pressed: boolean) => {
    Animated.spring(buttonScale, {
      toValue: pressed ? 0.95 : 1,
      friction: 3,
      useNativeDriver: true,
    }).start();
  };

  // Responsive styles
  const getCardWidth = () => {
    if (isDesktop) return '40%';
    if (isTablet) return '55%';
    return '100%';
  };

  const getLogoSize = () => {
    if (isDesktop) return 100;
    if (isTablet) return 90;
    return 80;
  };

  const getFontSize = (size: number) => {
    if (isDesktop) return size * 1.3;
    if (isTablet) return size * 1.15;
    return size;
  };

  const getPadding = () => {
    if (isDesktop) return 40;
    if (isTablet) return 32;
    return 24;
  };

  return (
    <KeyboardAvoidingView
      style={styles.container}
      behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
    >
      <ScrollView
        contentContainerStyle={[
          styles.scrollContainer,
          isLandscape && styles.scrollContainerLandscape,
        ]}
        keyboardShouldPersistTaps="handled"
        showsVerticalScrollIndicator={false}
      >
        <Animated.View
          style={[
            styles.inner,
            isLandscape && styles.innerLandscape,
            {
              opacity: fadeAnim,
              transform: [
                { translateY: slideAnim },
                { translateX: shakeAnim },
              ],
            },
          ]}
        >
          <View style={[
            styles.contentWrapper,
            isLandscape && styles.contentWrapperLandscape,
          ]}>
            {/* LEFT COLUMN - Header/Branding */}
            <View style={[
              styles.headerColumn,
              isLandscape && styles.headerColumnLandscape,
              !isLargeScreen && styles.headerColumnMobile,
            ]}>
              <Animated.View style={{ transform: [{ scale: fadeAnim }] }}>
                <Image
                  source={require('../../../assets/must-logo.jpg')}
                  style={[
                    styles.logo,
                    { width: getLogoSize(), height: getLogoSize() }
                  ]}
                />
              </Animated.View>
              <Text style={[
                styles.universityName,
                { fontSize: getFontSize(16) }
              ]}>
                MBEYA UNIVERSITY OF SCIENCE AND TECHNOLOGY
              </Text>
              <Text style={[
                styles.systemName,
                { fontSize: getFontSize(16) }
              ]}>
                MUST Complaint System
              </Text>
              <Text style={[
                styles.desc,
                { fontSize: getFontSize(12) }
              ]}>
                Report issues, track complaints and improve campus services
              </Text>
            </View>

            {/* RIGHT COLUMN - Login Form */}
            <Animated.View style={[
              styles.card,
              { 
                width: getCardWidth(),
                padding: getPadding(),
                transform: [{ scale: buttonScale }],
              },
              isLandscape && styles.cardLandscape,
              !isLargeScreen && styles.cardMobile,
            ]}>
              <Text style={[
                styles.loginTitle,
                { fontSize: getFontSize(22) }
              ]}>
                Student Login
              </Text>

              <View style={styles.inputContainer}>
                <Text style={[
                  styles.inputLabel,
                  { fontSize: getFontSize(13) }
                ]}>
                  Email or Registration Number
                </Text>
                <View style={styles.inputWrapper}>
                  <MaterialIcon name="email-outline" size={22} color="#666" style={styles.inputIcon} />
                  <TextInput
                    placeholder="Enter email or reg number"
                    value={login}
                    onChangeText={setLogin}
                    style={[
                      styles.input,
                      { fontSize: getFontSize(15) }
                    ]}
                    autoCapitalize="none"
                    placeholderTextColor="#999"
                    editable={!loading}
                  />
                </View>
              </View>

              <View style={styles.inputContainer}>
                <Text style={[
                  styles.inputLabel,
                  { fontSize: getFontSize(13) }
                ]}>
                  Password
                </Text>
                <View style={styles.inputWrapper}>
                  <MaterialIcon name="lock-outline" size={22} color="#666" style={styles.inputIcon} />
                  <TextInput
                    placeholder="Enter your password"
                    secureTextEntry={!showPassword}
                    value={password}
                    onChangeText={setPassword}
                    style={[
                      styles.input,
                      { fontSize: getFontSize(15) }
                    ]}
                    placeholderTextColor="#999"
                    editable={!loading}
                  />
                  <TouchableOpacity
                    onPress={() => setShowPassword(!showPassword)}
                    style={styles.eyeButton}
                  >
                    <Icon 
                      name={showPassword ? 'eye-off' : 'eye'} 
                      size={22} 
                      color="#666" 
                    />
                  </TouchableOpacity>
                </View>
              </View>

              <View style={styles.optionsRow}>
                <TouchableOpacity
                  style={styles.rememberRow}
                  onPress={() => setRememberMe(!rememberMe)}
                  activeOpacity={0.7}
                >
                  <View
                    style={[
                      styles.checkbox,
                      { backgroundColor: rememberMe ? '#0056A6' : '#fff' },
                    ]}
                  >
                    {rememberMe && <Text style={styles.checkmark}>✓</Text>}
                  </View>
                  <Text style={[
                    styles.rememberText,
                    { fontSize: getFontSize(13) }
                  ]}>
                    Remember Me
                  </Text>
                </TouchableOpacity>

                <TouchableOpacity
                  onPress={() => navigation.navigate('ForgotPassword')}
                  activeOpacity={0.7}
                >
                  <Text style={[
                    styles.forgot,
                    { fontSize: getFontSize(13) }
                  ]}>
                    Forgot Password?
                  </Text>
                </TouchableOpacity>
              </View>

              <Animated.View style={{ transform: [{ scale: buttonScale }] }}>
                <TouchableOpacity
                  style={[
                    styles.button,
                    loading && styles.buttonDisabled,
                    { paddingVertical: isDesktop ? 18 : 16 }
                  ]}
                  onPress={() => handleLogin()}
                  disabled={loading}
                  activeOpacity={0.8}
                >
                  {loading ? (
                    <ActivityIndicator color="#fff" size="small" />
                  ) : (
                    <Text style={[
                      styles.buttonText,
                      { fontSize: getFontSize(16) }
                    ]}>
                      LOGIN
                    </Text>
                  )}
                </TouchableOpacity>
              </Animated.View>

              {biometricAvailable && (
                <TouchableOpacity
                  style={styles.biometricButton}
                  onPress={handleBiometricLogin}
                  activeOpacity={0.7}
                >
                  <Icon 
                    name="finger-print" 
                    size={20} 
                    color="#0056A6" 
                    style={styles.biometricIcon} 
                  />
                  <Text style={[
                    styles.biometricText,
                    { fontSize: getFontSize(14) }
                  ]}>
                    Use Biometric Login
                  </Text>
                </TouchableOpacity>
              )}

              <Text style={[
                styles.register,
                { fontSize: getFontSize(14) }
              ]}>
                Don't have an account?{' '}
                <Text
                  style={styles.registerLink}
                  onPress={() => navigation.navigate('Register')}
                >
                  Register
                </Text>
              </Text>
            </Animated.View>
          </View>
        </Animated.View>
      </ScrollView>
    </KeyboardAvoidingView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#F5F7FB',
  },
  scrollContainer: {
    flexGrow: 1,
    justifyContent: 'center',
    padding: 20,
  },
  scrollContainerLandscape: {
    paddingHorizontal: 40,
  },
  inner: {
    flex: 1,
    justifyContent: 'center',
  },
  innerLandscape: {
    justifyContent: 'center',
  },
  contentWrapper: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
  },
  contentWrapperLandscape: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 40,
  },
  headerColumn: {
    alignItems: 'center',
    justifyContent: 'center',
    marginBottom: 30,
  },
  headerColumnLandscape: {
    flex: 1,
    marginBottom: 0,
    paddingRight: 20,
  },
  headerColumnMobile: {
    width: '100%',
  },
  logo: {
    borderRadius: 16,
    marginBottom: 16,
    resizeMode: 'contain',
    backgroundColor: '#fff',
    padding: 10,
  },
  universityName: {
    color: 'black',
    fontWeight: 'bold',
    textAlign: 'center',
    marginBottom: 8,
  },
  systemName: {
    fontWeight: 'bold',
    color: '#005288',
    letterSpacing: 0.5,
    textAlign: 'center',
    marginBottom: 8,
  },
  desc: {
    color: '#777',
    textAlign: 'center',
    paddingHorizontal: 20,
    lineHeight: 20,
  },
  card: {
    backgroundColor: '#fff',
    borderRadius: 20,
    elevation: 8,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.1,
    shadowRadius: 12,
    maxWidth: 500,
  },
  cardLandscape: {
    maxWidth: 450,
  },
  cardMobile: {
    width: '100%',
    maxWidth: 500,
  },
  loginTitle: {
    fontWeight: 'bold',
    marginBottom: 24,
    color: '#1a1a1a',
  },
  inputContainer: {
    marginBottom: 18,
  },
  inputLabel: {
    fontWeight: '600',
    color: '#444',
    marginBottom: 6,
  },
  inputWrapper: {
    flexDirection: 'row',
    alignItems: 'center',
    borderWidth: 1.5,
    borderColor: '#e0e0e0',
    borderRadius: 12,
    paddingHorizontal: 14,
    backgroundColor: '#fafafa',
  },
  inputIcon: {
    marginRight: 10,
  },
  input: {
    flex: 1,
    paddingVertical: 14,
    paddingRight: 10,
  },
  eyeButton: {
    padding: 8,
  },
  optionsRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 24,
  },
  rememberRow: {
    flexDirection: 'row',
    alignItems: 'center',
  },
  checkbox: {
    width: 20,
    height: 20,
    borderRadius: 6,
    borderWidth: 2,
    borderColor: '#0056A6',
    alignItems: 'center',
    justifyContent: 'center',
  },
  checkmark: {
    color: '#fff',
    fontSize: 14,
    fontWeight: 'bold',
  },
  rememberText: {
    color: '#555',
    marginLeft: 8,
  },
  forgot: {
    color: '#0056A6',
    fontWeight: '600',
  },
  button: {
    backgroundColor: '#0056A6',
    borderRadius: 12,
    alignItems: 'center',
    shadowColor: '#0056A6',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.3,
    shadowRadius: 8,
    elevation: 5,
  },
  buttonDisabled: {
    opacity: 0.7,
  },
  buttonText: {
    color: '#fff',
    fontWeight: 'bold',
    letterSpacing: 1.5,
  },
  biometricButton: {
    marginTop: 12,
    paddingVertical: 12,
    alignItems: 'center',
    justifyContent: 'center',
    flexDirection: 'row',
    backgroundColor: '#f0f4ff',
    borderRadius: 12,
    borderWidth: 1,
    borderColor: '#0056A6',
  },
  biometricIcon: {
    marginRight: 8,
  },
  biometricText: {
    color: '#0056A6',
    fontWeight: '600',
  },
  register: {
    textAlign: 'center',
    marginTop: 20,
    color: '#666',
  },
  registerLink: {
    color: '#0056A6',
    fontWeight: 'bold',
  },
});