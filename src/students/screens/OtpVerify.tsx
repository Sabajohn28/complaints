import React, { useState, useRef } from 'react';

import {
  View,
  Text,
  TextInput,
  TouchableOpacity,
  StyleSheet,
  Alert,
  ActivityIndicator,
} from 'react-native';


import { API_BASE } from '../../services/api';

const VERIFY_URL = `${API_BASE}/verify_otp.php`;

const RESEND_URL = `${API_BASE}/resend_otp.php`;


export default function VerifyEmailScreen(
{
 route,
 navigation
}:any
){

const {email}=route.params;



const [otp,setOtp]=useState([
'','','','','',''
]);


const [loading,setLoading]=useState(false);


const [resending,setResending]=useState(false);


const inputs =
useRef<Array<TextInput|null>>([]);



const handleChange=(value:string,index:number)=>{


const clean=value.replace(/[^0-9]/g,'');


const newOtp=[...otp];

newOtp[index]=clean;


setOtp(newOtp);



if(clean && index<5){

inputs.current[index+1]?.focus();

}



if(
newOtp.join('').length===6
){

verifyOtp(newOtp.join(''));

}


};




const verifyOtp=async(code?:string)=>{


const finalOtp=
code ?? otp.join('');



if(finalOtp.length!==6){

Alert.alert(
'Invalid OTP',
'Enter all 6 digits'
);

return;

}



if(loading)return;



setLoading(true);



try{


const response=
await fetch(
VERIFY_URL,
{

method:'POST',

headers:{
'Content-Type':
'application/json'
},


body:JSON.stringify({

email,

otp:finalOtp

})

}

);



const data=
await response.json();



console.log(
"VERIFY RESPONSE:",
data
);



if(data.success){


Alert.alert(
'Success',
'Email verified successfully',

[
{
text:'Login',

onPress:()=>navigation.replace('Login')

}

]

);



}
else{


Alert.alert(
'Verification Failed',
data.message
);


}




}

catch(error){


console.log(error);


Alert.alert(
'Error',
'Unable to verify OTP'
);


}


finally{

setLoading(false);

}



};
const resendOtp = async () => {

  if (resending) return;


  setResending(true);


  try {

    const response = await fetch(
      RESEND_URL,
      {
        method: 'POST',

        headers: {
          'Content-Type': 'application/json',
        },

        body: JSON.stringify({
          email,
        }),
      }
    );


    const data = await response.json();


    console.log(
      "RESEND RESPONSE:",
      data
    );


    if (data.success) {

      Alert.alert(
        'Success',
        'A new OTP has been sent to your email'
      );

      setOtp([
        '',
        '',
        '',
        '',
        '',
        ''
      ]);

      inputs.current[0]?.focus();


    } else {

      Alert.alert(
        'Error',
        data.message || 'Failed to resend OTP'
      );

    }


  } catch(error) {


    console.log(error);


    Alert.alert(
      'Network Error',
      'Unable to resend OTP'
    );


  } finally {


    setResending(false);


  }

};




return (

<View style={styles.container}>

<Text style={styles.title}>
Verify Your Email
</Text>


<Text style={styles.subtitle}>
{email}
</Text>



<View style={styles.otpContainer}>

{
otp.map((digit,index)=>(

<TextInput

key={index}


ref={(ref)=>{

inputs.current[index]=ref;

}}


style={styles.otpBox}


keyboardType="number-pad"


maxLength={1}


value={digit}


onChangeText={
(value)=>
handleChange(
value,
index
)
}


/>

))

}

</View>




<TouchableOpacity

style={styles.button}

onPress={()=>
verifyOtp()
}

disabled={loading}

>


{
loading ?

<ActivityIndicator
color="#fff"
/>

:

<Text style={styles.buttonText}>
Verify OTP
</Text>

}


</TouchableOpacity>





<TouchableOpacity

onPress={resendOtp}

disabled={resending}

>


<Text style={styles.resend}>

{

resending ?

"Sending..."

:

"Resend OTP"

}

</Text>


</TouchableOpacity>



</View>

);

}




const styles = StyleSheet.create({

container:{

flex:1,

    backgroundColor:'#0d1b4c',

justifyContent:'center',

padding:20,

},



title:{

fontSize:24,

fontWeight:'bold',

color:'#fff',

textAlign:'center',

marginBottom:10,

},



subtitle:{

color:'#ddd',

textAlign:'center',

marginBottom:35,

fontSize:14,

},



otpContainer:{

flexDirection:'row',

justifyContent:'space-between',

marginBottom:35,

},



otpBox:{

width:45,

height:55,

backgroundColor:'#fff',

borderRadius:10,

fontSize:22,

textAlign:'center',

fontWeight:'bold',

color:'#000',

},



button:{

backgroundColor:'#0d6efd',

paddingVertical:14,

borderRadius:10,

alignItems:'center',

},



buttonText:{

color:'#fff',

fontWeight:'bold',

fontSize:16,

},



resend:{

color:'#fff',

textAlign:'center',

marginTop:25,

fontWeight:'bold',

textDecorationLine:'underline',

},


});