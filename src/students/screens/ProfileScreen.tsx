import React, {
  useEffect,
  useState,
} from 'react';

import {
  View,
  Text,
  StyleSheet,
  TextInput,
  TouchableOpacity,
  Image,
  ActivityIndicator,
  Alert,
  ScrollView,
  KeyboardAvoidingView,
  Platform,
} from 'react-native';


import * as ImagePicker from 'expo-image-picker';
import * as ImageManipulator from 'expo-image-manipulator';
import * as FileSystem from 'expo-file-system/legacy';

import { MaterialIcons } from '@expo/vector-icons';

import AppHeader from '../components/AppHeader';

import {
  getUserData,
  storeUserData,
} from '../../storage/auth';

import { API_BASE, ASSETS_BASE } from '../../config/api';
const API_URL = `${API_BASE}/profile.php`;

export default function ProfileScreen() {


  const [user, setUser] =
    useState<any>(null);


  const [userId, setUserId] =
    useState<number | null>(null);


  const [loading, setLoading] =
    useState(true);


  const [uploading, setUploading] =
    useState(false);



  const [image, setImage] =
    useState<any>(null);



  const [passwords, setPasswords] =
    useState({

      current: '',
      new: '',
      confirm: '',

    });



  useEffect(() => {

    initializeProfile();

  }, []);





  /*
  ============================
     LOAD LOGGED USER
  ============================
  */


  const initializeProfile =
    async () => {


      try {


        const auth =
          await getUserData();



        if (!auth) {


          Alert.alert(
            'Error',
            'User not logged in'
          );


          return;

        }
        console.log("AUTH DATA:");
        console.log(auth);

        const id =
          auth.user_id ??
          auth.id ??
          auth.user?.id;

        if(!id){

          Alert.alert(
            'Error',
            'Invalid user information'
          );

          return;

        }

        setUserId(id);
        await loadProfile(id);

      }
      catch(error){
        console.log(
          error
        );


        Alert.alert(
          'Error',
          'Unable to load profile'
        );


      }


    };
  /*
  ============================
       FETCH PROFILE
  ============================
  */


  const loadProfile =
    async(id:number)=>{


      try{


        const response =
          await fetch(
            `${API_URL}?user_id=${id}`
          );



        const json =
          await response.json();



        if(json.success){


          setUser(
            json.user
          );


        }

        else{


          Alert.alert(
            'Error',
            json.message
          );


        }


      }

      catch(error){


        console.log(
          error
        );


        Alert.alert(
          'Error',
          'Failed to load profile'
        );


      }

      finally{


        setLoading(false);


      }


    };
  /*
  ============================
       PICK IMAGE
  ============================
  */


  const openPicker = ()=>{


    Alert.alert(

      'Profile Picture',

      'Choose image source',

      [

        {
          text:'Camera',

          onPress:()=>pickImage(true)

        },


        {
          text:'Gallery',

          onPress:()=>pickImage(false)

        },


        {
          text:'Cancel',

          style:'cancel'

        }

      ]

    );


  };

  const pickImage =
    async(useCamera:boolean)=>{


      try{


        const permission =
          useCamera

          ? await ImagePicker.requestCameraPermissionsAsync()

          : await ImagePicker.requestMediaLibraryPermissionsAsync();

        if(!permission.granted){
          Alert.alert(
            'Permission Required',
            'Allow access to continue'
          );

          return;
        }

        const result =

          useCamera

          ?

          await ImagePicker.launchCameraAsync({

            allowsEditing:true,

            aspect:[1,1],

            quality:1,

          })


          :

          await ImagePicker.launchImageLibraryAsync({

            allowsEditing:true,

            aspect:[1,1],

            quality:1,

          });

        if(result.canceled)
          return;

        const processed =

          await ImageManipulator.manipulateAsync(

            result.assets[0].uri,


            [

              {

                resize:{

                  width:800

                }

              }

            ],


            {

              compress:0.7,

              format:
                ImageManipulator.SaveFormat.JPEG

            }

          );

        setImage({

          uri:
            processed.uri

        });
      }

      catch(error){


        console.log(
          "IMAGE ERROR:",
          error
        );
      }
    };
      /*
  ============================
       SAVE PROFILE
  ============================
  */


  const saveProfile =
    async()=>{


      if(!userId)
        return;




      if(
        !user?.full_name ||
        !user?.email
      ){


        Alert.alert(
          'Validation',
          'Name and Email are required'
        );


        return;


      }




      try{


        setUploading(true);




        /*
        ==========================
        IMAGE UPDATE
        ==========================
        */


        if(image?.uri){



          const upload =
            await FileSystem.uploadAsync(

              API_URL,

              image.uri,

              {
                httpMethod:'POST',
                // expo-file-system exports UploadType enum directly
                uploadType: 1,
                fieldName:
                  'profile_picture',
                mimeType:
                  'image/jpeg',

                parameters:{
                  user_id:
                    String(userId),
                  full_name:
                    user.full_name,
                  email:
                    user.email,
                  phone_number:
                    user.phone_number ?? '',
                  registration_number:
                    user.registration_number ?? ''

                }



              }

            );

          console.log(
            "IMAGE UPLOAD:",
            upload.body
          );
          const json =
            JSON.parse(
              upload.body
            );

          if(json.success){
            setUser(
              json.user
            );
            setImage(null);
            Alert.alert(
              'Success',
              'Profile updated successfully'
            );

            await loadProfile(
              userId
            );



          }

          else{


            Alert.alert(
              'Error',
              json.message
            );


          }



          return;



        }






        /*
        ==========================
        TEXT ONLY UPDATE
        ==========================
        */



        const formData =
          new FormData();




        formData.append(

          'user_id',

          String(userId)

        );



        formData.append(

          'full_name',

          user.full_name

        );



        formData.append(

          'email',

          user.email

        );



        formData.append(

          'phone_number',

          user.phone_number ?? ''

        );



        formData.append(

          'registration_number',

          user.registration_number ?? ''

        );





        const response =
          await fetch(

            API_URL,

            {

              method:'POST',

              body:formData

            }

          );





        const text = await response.text();

        console.log("PROFILE RAW RESPONSE:");
        console.log(text);

        let json;

        try {
         json = JSON.parse(text);
        } catch (error) {
          Alert.alert(
           "Server Error",
           text.substring(0,300)
        );
        return;
       }

        if (json.success) {
          const updatedUser = json.user;
          // update profile picture cache-buster if provided
          if (json.user?.profile_picture_url) {
            updatedUser.profile_picture_url = json.user.profile_picture_url + '?t=' + Date.now();
          }

          setUser(updatedUser);
          setImage(null);

          Alert.alert('Success', 'Profile updated successfully');
        } else {
          Alert.alert('Error', json.message);
        }





      }

      catch(error){



        console.log(

          "PROFILE UPDATE ERROR:",

          error

        );



        Alert.alert(

          'Network Error',

          'Unable to update profile'

        );



      }


      finally{


        setUploading(false);


      }


    };








  /*
  ============================
       PASSWORD
  ============================
  */


  const changePassword =
    ()=>{


      Alert.alert(

        'Coming Soon',

        'Password API will be connected here'

      );


    };








  /*
  ============================
       LOADING SCREEN
  ============================
  */


  if(loading){


    return (

      <View style={styles.center}>


        <ActivityIndicator

          size="large"

          color="#0056A6"

        />


      </View>

    );


  }







 const avatar =
  image?.uri ||
  (
    user?.profile_picture
      ? `${ASSETS_BASE}/uploads/${user.profile_picture}?t=${Date.now()}`
      : `https://ui-avatars.com/api/?name=${encodeURIComponent(
          user?.full_name ?? 'User'
        )}`
  );






  return (

    <View style={styles.container}>


      <AppHeader />

      <KeyboardAvoidingView

        style={{flex:1}}

        behavior={

          Platform.OS === 'ios'

          ?

          'padding'

          :

          'height'

        }

      >

      <ScrollView

        contentContainerStyle={styles.content}

        keyboardShouldPersistTaps="handled"

        showsVerticalScrollIndicator={false}

      >

        <View style={styles.imageWrapper}>


          <Image

            key={avatar}
            source={{ uri: avatar }}

            style={styles.avatar}

          />

          <TouchableOpacity

            style={styles.cameraIcon}

            onPress={openPicker}

          >

            <MaterialIcons
              name="camera-alt"
              size={22}
              color="#fff"
            />

          </TouchableOpacity>
        </View>

        <View style={styles.card}>


          <TextInput

            style={styles.input}

            placeholder="Full Name"

            value={
              user?.full_name
            }
            onChangeText={(text)=>

              setUser({

                ...user,

                full_name:text

              })

            }

          />
          <TextInput

            style={styles.input}

            placeholder="Email"

            keyboardType="email-address"

            autoCapitalize="none"

            value={
              user?.email
            }
            onChangeText={(text)=>

              setUser({

                ...user,

                email:text

              })

            }

          />

          <TextInput

            style={styles.input}

            placeholder="Phone Number"

            keyboardType="phone-pad"

            value={
              user?.phone_number
            }

            onChangeText={(text)=>

              setUser({

                ...user,

                phone_number:text

              })

            }

          />

          <View style={styles.infoRow}>
            <Text style={styles.infoLabel}>

              Registration Number

            </Text>

            <Text style={styles.infoValue}>

              {
                user?.registration_number ||
                'Not assigned'
              }
            </Text>
          </View>

          <TouchableOpacity

            style={styles.saveBtn}

            disabled={uploading}

            onPress={saveProfile}

          >


            {

            uploading

            ?
            <ActivityIndicator color="#fff"/>
            :
            <Text style={styles.saveText}>
              Save Profile
            </Text>
            }
          </TouchableOpacity>

        </View>
                <View style={styles.card}>

          <Text style={styles.sectionTitle}>
            Change Password
          </Text>

          <TextInput
            style={styles.input}
            placeholder="Current Password"
            secureTextEntry
            value={
              passwords.current
            }

            onChangeText={(text)=>
              setPasswords({
                ...passwords,
                current:text
              })
            }
          />
          <TextInput
            style={styles.input}
            placeholder="New Password"
            secureTextEntry
            value={
              passwords.new
            }
            onChangeText={(text)=>
              setPasswords({
                ...passwords,
                new:text
              })
            }
          />

          <TextInput
            style={styles.input}
            placeholder="Confirm Password"
            secureTextEntry
            value={
              passwords.confirm
            }

            onChangeText={(text)=>
              setPasswords({
                ...passwords,
                confirm:text
              })
            }
          />
          <TouchableOpacity
            style={styles.saveBtn}
            onPress={changePassword}
          >
            <Text style={styles.saveText}>
              Update Password
            </Text>
          </TouchableOpacity>
        </View>
      </ScrollView>
      </KeyboardAvoidingView>
    </View>
  );
}

const styles =
StyleSheet.create({

  container:{
    flex:1,
    backgroundColor:'#F5F7FB',
  },

  content:{
    padding:16,
    paddingBottom:40,
    maxWidth:600,
    alignSelf:'center',
    width:'100%',
  },

  center:{
    flex:1,
    justifyContent:'center',
    alignItems:'center',
  },

  imageWrapper:{
    alignItems:'center',
    marginTop:10,
    marginBottom:20,
    position:'relative',
  },

  avatar:{
    width:120,
    height:120,
    borderRadius:60,
    borderWidth:3,
    borderColor:'#0056A6',
    backgroundColor:'#eee',
  },

  cameraIcon:{
    position:'absolute',
    bottom:0,
    backgroundColor:'#0056A6',
    width:38,
    height:38,
    borderRadius:19,
    justifyContent:'center',
    alignItems:'center',
    elevation:3,
  },

  card:{
    backgroundColor:'#fff',
    borderRadius:12,
    padding:16,
    marginBottom:18,
    elevation:2,
    shadowColor:'#000',
    shadowOpacity:0.08,
    shadowRadius:4,

    shadowOffset:{
      width:0,
      height:2,
    },

  },

  sectionTitle:{
    fontSize:18,
    fontWeight:'bold',
    color:'#003366',
    marginBottom:15,
  },

  input:{
    borderWidth:1,
    borderColor:'#ddd',
    borderRadius:10,
    paddingHorizontal:14,
    paddingVertical:12,
    marginBottom:12,
    fontSize:15,
    backgroundColor:'#fff',
    color:'#000',
  },

  infoRow:{
    marginBottom:18,
  },

  infoLabel:{
    fontSize:13,
    color:'#666',
    marginBottom:4,
  },

  infoValue:{
    fontSize:15,
    fontWeight:'600',
    color:'#222',
  },

  saveBtn:{
    backgroundColor:'#0056A6',
    borderRadius:10,
    paddingVertical:14,
    justifyContent:'center',
    alignItems:'center',
    marginTop:5,
  },

  saveText:{
    color:'#fff',
    fontSize:16,
    fontWeight:'bold',


  },
});