import React, { useRef, useState } from 'react';
import {
  View,
  Text,
  TextInput,
  TouchableOpacity,
  StyleSheet,
  Alert,
  ActivityIndicator,
  KeyboardAvoidingView,
  Platform,
} from 'react-native';


import { API_BASE } from '../../config/api';

const VERIFY_API = `${API_BASE}/verify_otp.php`;

const RESEND_API = `${API_BASE}/resend_otp.php`;


export default function VerifyEmail({
  route,
  navigation,
}: any) {


  const { email } = route.params;



  const [otp, setOtp] = useState([
    '',
    '',
    '',
    '',
    '',
    '',
  ]);



  const [loading, setLoading] = useState(false);



  const [resending, setResending] = useState(false);



  const inputs =
    useRef<Array<TextInput | null>>([]);





  /*
  =====================
  HANDLE OTP INPUT
  =====================
  */


  const handleChange = (
    value: string,
    index: number
  ) => {


    const newOtp = [...otp];


    newOtp[index] = value;


    setOtp(newOtp);



    if(
      value &&
      index < 5
    ){

      inputs.current[index + 1]?.focus();

    }




    if(
      newOtp.join('').length === 6
    ){

      verifyOtp(
        newOtp.join('')
      );

    }


  };






  /*
  =====================
  VERIFY OTP
  =====================
  */


  const verifyOtp = async (
    code?: string
  ) => {


    const finalOtp =
      code ?? otp.join('');



    if(finalOtp.length !== 6){

      Alert.alert(
        'Error',
        'Enter 6 digit OTP'
      );

      return;

    }



    try {


      setLoading(true);



      const response =
        await fetch(
          VERIFY_API,
          {

            method:'POST',

            headers:{
              'Content-Type':
              'application/json',
            },


            body:JSON.stringify({

              email,

              otp:finalOtp

            })

          }
        );



      const text =
        await response.text();

      console.log("VERIFY OTP RESPONSE:");
      console.log(text);

      const data = JSON.parse(text);




      if(data.success){


        Alert.alert(

          'Verified',

          'Email verified successfully',

          [

            {

              text:'Login',

              onPress:()=>{

                navigation.replace(
                  'Login'
                );

              }

            }

          ]

        );


      }
      else{


        Alert.alert(

          'Verification Failed',

          data.message ||
          'Invalid OTP'

        );


      }



    }
    catch(error){


      console.log(error);


      Alert.alert(

        'Error',

        'Network error'

      );


    }
    finally{


      setLoading(false);


    }


  };








  /*
  =====================
  RESEND OTP
  =====================
  */


  const resendOtp = async()=>{


    try{


      setResending(true);



      const response =
        await fetch(

          RESEND_API,

          {

            method:'POST',

            headers:{

              'Content-Type':
              'application/json'

            },


            body:JSON.stringify({

              email

            })

          }

        );



      const text =
        await response.json();
        console.log("RESEND OTP RESPONSE:");
        console.log(text);
        const data = JSON.parse(text);

      if(data.success){

        Alert.alert(

          'Success',

          'New OTP sent to your email'

        );


      }
      else{


        Alert.alert(

          'Error',

          data.message

        );


      }




    }
    catch(error){


      Alert.alert(

        'Error',

        'Unable to resend OTP'

      );


    }
    finally{


      setResending(false);


    }


  };








  return (

    <KeyboardAvoidingView

      style={styles.container}

      behavior={
        Platform.OS === 'ios'
        ? 'padding'
        : undefined
      }

    >



      <View style={styles.card}>


        <Text style={styles.title}>

          Verify Your Email

        </Text>



        <Text style={styles.subtitle}>

          Enter the 6-digit code sent to

        </Text>



        <Text style={styles.email}>

          {email}

        </Text>





        <View style={styles.otpContainer}>


          {
            otp.map(
              (digit,index)=>(

                <TextInput

                  key={index}

                  ref={ref => {
                    inputs.current[index] = ref;
                  }}


                  style={styles.otpBox}


                  keyboardType="number-pad"


                  maxLength={1}


                  value={digit}


                  onChangeText={
                    value=>
                    handleChange(
                      value,
                      index
                    )
                  }


                />

              )
            )
          }


        </View>





        <TouchableOpacity

          style={styles.button}

          disabled={loading}

          onPress={()=>
            verifyOtp()
          }

        >


          {
            loading ?

            <ActivityIndicator color="#fff"/>

            :

            <Text style={styles.buttonText}>

              Verify Email

            </Text>

          }



        </TouchableOpacity>





        <TouchableOpacity

          disabled={resending}

          onPress={resendOtp}

        >

          {

            resending ?

            <ActivityIndicator
              color="#0d6efd"
            />

            :

            <Text style={styles.resend}>

              Resend OTP

            </Text>

          }


        </TouchableOpacity>



      </View>



    </KeyboardAvoidingView>

  );


}





const styles = StyleSheet.create({


container:{


flex:1,

backgroundColor:'#0d1b4c',

justifyContent:'center',

padding:20,


},



card:{


backgroundColor:'#fff',

borderRadius:15,

padding:25,


},



title:{


fontSize:24,

fontWeight:'bold',

color:'#0d1b4c',

textAlign:'center',

marginBottom:10,


},



subtitle:{


textAlign:'center',

color:'#666',


},



email:{


textAlign:'center',

fontWeight:'bold',

color:'#0d6efd',

marginBottom:30,


},



otpContainer:{


flexDirection:'row',

justifyContent:'space-between',

marginBottom:30,


},



otpBox:{


width:42,

height:50,

borderWidth:1,

borderColor:'#ddd',

borderRadius:8,

textAlign:'center',

fontSize:20,

backgroundColor:'#f9f9f9',


},



button:{


backgroundColor:'#0d6efd',

padding:14,

borderRadius:8,

alignItems:'center',

marginBottom:20,


},



buttonText:{


color:'#fff',

fontWeight:'bold',

fontSize:16,


},



resend:{


textAlign:'center',

color:'#0d6efd',

fontWeight:'bold',

textDecorationLine:'underline',


},



});