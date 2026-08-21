import React from 'react';
import { NavigationContainer } from '@react-navigation/native';
import { createNativeStackNavigator } from '@react-navigation/native-stack';

import LoginScreen from '../screens/LoginScreen';
import RegisterScreen from '../screens/RegisterScreen';
import OtpVerifyScreen from '../screens/OtpVerify';
import DrawerNavigator from './DrawerNavigator';
import ComplaintDetail from '../screens/ComplaintDetail';
import VerifyEmail from '../screens/VerifyEmail';
import ForgotPasswordScreen from '../screens/ForgotPasswordScreen';
import ResetPasswordScreen from '../screens/ResetPasswordScreen';


export type RootStackParamList = {
  Login: undefined;

  Register: undefined;

  OtpVerify: {
    email: string;
  };

  Main: undefined;

  ComplaintDetail: {
    complaint: any;
  };

  VerifyEmail: {
    email: string;
  };

  ForgotPassword: undefined;

  ResetPassword: {
    email: string;
  };
};


const Stack = createNativeStackNavigator<RootStackParamList>();


export default function AppNavigator() {

  return (

    <NavigationContainer>

      <Stack.Navigator

        initialRouteName="Login"

        screenOptions={{
          headerShown:false,
        }}

      >

        {/* Authentication */}

        <Stack.Screen
          name="Login"
          component={LoginScreen}
        />


        <Stack.Screen
          name="Register"
          component={RegisterScreen}
        />


        <Stack.Screen
          name="OtpVerify"
          component={OtpVerifyScreen}
        />


        <Stack.Screen
          name="VerifyEmail"
          component={VerifyEmail}
        />

        <Stack.Screen
          name="ForgotPassword"
          component={ForgotPasswordScreen}
          options={{
            headerShown: true,
            title: "Forgot Password",
          }}
        />

        <Stack.Screen
          name="ResetPassword"
          component={ResetPasswordScreen}
          options={{
            headerShown: true,
            title: "Reset Password",
          }}
        />


        {/* Main Application */}

        <Stack.Screen
          name="Main"
          component={DrawerNavigator}
        />


        {/* Complaint Details */}

        <Stack.Screen
          name="ComplaintDetail"
          component={ComplaintDetail}

          options={{
            headerShown:true,
            title:"Complaint Details",
            animation:"slide_from_right",
          }}

        />

      </Stack.Navigator>

    </NavigationContainer>

  );
}