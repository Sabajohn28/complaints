import React, { useState } from 'react';
import {
  View,
  Text,
  TextInput,
  TouchableOpacity,
  StyleSheet,
  Image,
  ScrollView,
  Alert,
  ActivityIndicator,
  KeyboardAvoidingView,
  Platform,
} from 'react-native';

import { API_BASE } from '../../config/api';

const API_URL = `${API_BASE}/register.php`;

export default function RegisterScreen({ navigation }: any) {
  const [fullName, setFullName] = useState('');
  const [email, setEmail] = useState('');
  const [regNo, setRegNo] = useState('');
  const [phone, setPhone] = useState('');
  const [password, setPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');
  const [loading, setLoading] = useState(false);

  const handleRegister = async () => {
    if (!fullName || !email || !regNo || !password || !confirmPassword) {
      Alert.alert('Error', 'Please fill all required fields');
      return;
    }

    if (password !== confirmPassword) {
      Alert.alert('Error', 'Passwords do not match');
      return;
    }

    setLoading(true);

    try {
      const res = await fetch(API_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          full_name: fullName,
          email,
          registration_number: regNo,
          phone_number: phone,
          password,
          confirm_password: confirmPassword,
        }),
      });

      const data = await res.json();

      if (data.success) {
       Alert.alert('Success', 'Account created. Check your email for OTP', [
        {
          text: 'Continue',
          onPress: () =>
          navigation.navigate('VerifyEmail', {
          email: email,
         }),
        },
        ]);
      } else {
        Alert.alert('Error', data.message || 'Registration failed');
      }
    } catch (e) {
      Alert.alert('Error', 'Network error');
    } finally {
      setLoading(false);
    }
  };

  return React.createElement(
    KeyboardAvoidingView,
    {
      style: { flex: 1 },
      behavior: Platform.OS === 'ios' ? 'padding' : 'height',
    },
    React.createElement(
      ScrollView,
      {
        contentContainerStyle: styles.wrapper,
        keyboardShouldPersistTaps: 'handled',
      },
      React.createElement(
        View,
        { style: styles.card },
        React.createElement(
          View,
          { style: styles.header },
          React.createElement(Image, {
            source: require('../../../assets/must-logo.jpg'),
            style: styles.logo,
          }),
          React.createElement(Text, { style: styles.title }, 'MUST Student Registration'),
          React.createElement(
            Text,
            { style: styles.subtitle },
            'Mbeya University of Science and Technology'
          )
        ),
        React.createElement(
          View,
          { style: styles.formGroup },
          React.createElement(Text, { style: styles.label }, 'Full Name'),
          React.createElement(TextInput, {
            style: styles.input,
            value: fullName,
            onChangeText: setFullName,
          })
        ),
        React.createElement(
          View,
          { style: styles.formGroup },
          React.createElement(Text, { style: styles.label }, 'Email Address'),
          React.createElement(TextInput, {
            style: styles.input,
            value: email,
            onChangeText: setEmail,
            keyboardType: 'email-address',
          })
        ),
        React.createElement(
          View,
          { style: styles.formGroup },
          React.createElement(Text, { style: styles.label }, 'Registration Number'),
          React.createElement(TextInput, {
            style: styles.input,
            value: regNo,
            onChangeText: setRegNo,
          })
        ),
        React.createElement(
          View,
          { style: styles.formGroup },
          React.createElement(Text, { style: styles.label }, 'Phone Number'),
          React.createElement(TextInput, {
            style: styles.input,
            value: phone,
            onChangeText: setPhone,
          })
        ),
        React.createElement(
          View,
          { style: styles.formGroup },
          React.createElement(Text, { style: styles.label }, 'Password'),
          React.createElement(TextInput, {
            style: styles.input,
            secureTextEntry: true,
            value: password,
            onChangeText: setPassword,
          })
        ),
        React.createElement(
          View,
          { style: styles.formGroup },
          React.createElement(Text, { style: styles.label }, 'Confirm Password'),
          React.createElement(TextInput, {
            style: styles.input,
            secureTextEntry: true,
            value: confirmPassword,
            onChangeText: setConfirmPassword,
          })
        ),
        React.createElement(
          TouchableOpacity,
          {
            style: styles.button,
            onPress: handleRegister,
            disabled: loading,
          },
          loading
            ? React.createElement(ActivityIndicator, { color: '#fff' })
            : React.createElement(Text, { style: styles.buttonText }, 'Create Account')
        ),
        React.createElement(
          Text,
          { style: styles.bottomText },
          'Already have an account? ',
          React.createElement(
            Text,
            {
              style: styles.link,
              onPress: () => navigation.navigate('Login'),
            },
            'Login'
          )
        )
      )
    )
  );
}

/* ================= STYLES ================= */
const styles = StyleSheet.create({
  wrapper: {
    flexGrow: 1,
    backgroundColor: '#0d1b4c',
    justifyContent: 'center',
    paddingHorizontal: 15,   // ✅ FIX: side spacing
    paddingVertical: 20,
  },

  card: {
    width: '100%',
    maxWidth: 520,
    backgroundColor: '#fff',
    borderRadius: 15,
    padding: 20,
    marginHorizontal: 10,
    borderTopWidth: 5,
    borderTopColor: '#0d1b4c',
    alignSelf: 'center',
  },

  header: {
    alignItems: 'center',
    marginBottom: 20,
  },

  logo: {
    width: 90,
    height: 90,
    resizeMode: 'contain',
    marginBottom: 10,
  },

  title: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#0d1b4c',
    textAlign: 'center',
  },

  subtitle: {
    fontSize: 12,
    color: '#666',
    textAlign: 'center',
    marginTop: 4,
  },

  formGroup: {
    marginBottom: 12,
  },

  label: {
    marginBottom: 5,
    color: '#333',
    fontWeight: '500',
  },

  input: {
    width: '100%',
    borderWidth: 1,
    borderColor: '#ddd',
    borderRadius: 8,
    padding: 10,
    backgroundColor: '#f9f9f9',
  },

  button: {
    backgroundColor: '#0d6efd',
    padding: 12,
    borderRadius: 8,
    alignItems: 'center',
    marginTop: 10,
  },

  buttonText: {
    color: '#fff',
    fontWeight: 'bold',
  },

  bottomText: {
    textAlign: 'center',
    marginTop: 15,
    color: '#555',
  },

  link: {
    color: '#0d6efd',
    fontWeight: 'bold',
  },
});