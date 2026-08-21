import React, { useEffect, useState } from 'react';
import {
  View,
  Text,
  TextInput,
  TouchableOpacity,
  ScrollView,
  StyleSheet,
  Alert,
  ActivityIndicator,
  Switch,
  KeyboardAvoidingView,
  Platform,
  Image,
} from 'react-native';

import * as DocumentPicker from 'expo-document-picker';
import * as ImagePicker from 'expo-image-picker';

import AppHeader from '../components/AppHeader';
import { getUserData } from '../../storage/auth';
import api, { API_BASE } from '../../services/api';

const CATEGORY_URL = `${API_BASE}/categories.php`;

export default function NewComplaintScreen({ navigation }: any) {
  /* =========================
     FORM STATES
  ========================= */

  const [categories, setCategories] = useState<any[]>([]);
  const [categoryId, setCategoryId] = useState<number | null>(null);

  const [title, setTitle] = useState('');
  const [description, setDescription] = useState('');

  const [anonymous, setAnonymous] = useState(false);

  const [loading, setLoading] = useState(false);

  const [sentiment, setSentiment] = useState<any>(null);

  const [urgency, setUrgency] = useState('Low');

  const [file, setFile] = useState<any>(null);

  /* =========================
     LOAD CATEGORIES
  ========================= */

  useEffect(() => {
    loadCategories();
  }, []);

  const loadCategories = async () => {
    try {
      const res = await fetch(CATEGORY_URL);

      const json = await res.json();

      console.log('Categories:', json);

      if (json.success) {
        setCategories(json.data);
      } else {
        Alert.alert('Error', 'Unable to load categories');
      }
    } catch (error) {
      console.log(error);
      Alert.alert('Network Error', 'Failed to load categories');
    }
  };


  /* =========================
     PICK DOCUMENT
  ========================= */

  const pickDocument = async () => {
    try {
      const result =
        await DocumentPicker.getDocumentAsync({
          type: '*/*',
          copyToCacheDirectory: true,
        });

      if (!result.canceled) {
        setFile(result.assets[0]);
      }
    } catch (e) {
      console.log(e);
    }
  };

  /* =========================
     PICK IMAGE
  ========================= */

  const pickImage = async () => {
    const permission =
      await ImagePicker.requestMediaLibraryPermissionsAsync();

    if (!permission.granted) {
      Alert.alert(
        'Permission Required',
        'Gallery permission is required.'
      );
      return;
    }

    const result =
      await ImagePicker.launchImageLibraryAsync({
        mediaTypes: ['images'],
        quality: 0.8,
      });

    if (!result.canceled) {
      setFile(result.assets[0]);
    }
  };

  /* =========================
     SUBMIT COMPLAINT
     (continues in Part 2)
  ========================= */

const handleSubmit = async () => {
  if (!categoryId || !title.trim() || !description.trim()) {
    Alert.alert(
      'Missing Information',
      'Please fill in all required fields.'
    );
    return;
  }

  try {
    setLoading(true);

    const user = await getUserData();

    const formData = new FormData();

    formData.append('user_id', String(user.user_id));
    formData.append('category_id', String(categoryId));
    formData.append('title', title);
    formData.append('description', description);
    formData.append(
      'is_anonymous',
      anonymous ? '1' : '0'
    );

    formData.append(
      'urgency',
      urgency.toLowerCase()
    );

    if (file) {
      formData.append(
        'attachment',
        {
          uri: file.uri,
          name:
            file.name ||
            `evidence_${Date.now()}.jpg`,
          type:
            file.mimeType ||
            file.type ||
            'application/octet-stream',
        } as any
      );
    }

    const response = await api.post(
      'submit_complaint.php',
      formData,
      {
        headers: {
          'Content-Type':
            'multipart/form-data',
        },
      }
    );

    console.log(response.data);

    if (response.data.success) {
      Alert.alert(
        'Complaint Submitted',
        `Tracking ID:\n\n${response.data.tracking_id}`,
        [
          {
            text: 'OK',
            onPress: () =>
              navigation.goBack(),
          },
        ]
      );
    } else {
      Alert.alert(
        'Submission Failed',
        response.data.message
      );
    }
  } catch (error) {
    console.log(error);

    Alert.alert(
      'Network Error',
      'Unable to connect to server.'
    );
  } finally {
    setLoading(false);
  }
};

return (
  <View style={styles.container}>
    <AppHeader />

    <KeyboardAvoidingView
      style={{ flex: 1 }}
      behavior={
        Platform.OS === 'ios'
          ? 'padding'
          : undefined
      }
    >
      <ScrollView
        keyboardShouldPersistTaps="handled"
        showsVerticalScrollIndicator={false}
        contentContainerStyle={
          styles.content
        }
      >
        <Text style={styles.pageTitle}>
          Submit Complaint
        </Text>

        <Text style={styles.subtitle}>
          Fill in the details below to
          submit your complaint.
        </Text>

        <Text style={styles.label}>
          Complaint Category
        </Text>

        <View
          style={styles.categoryContainer}
        >
          {categories.map((item) => (
            <TouchableOpacity
              key={item.id}
              style={[
                styles.categoryCard,
                categoryId === item.id &&
                  styles.categoryCardActive,
              ]}
              onPress={() =>
                setCategoryId(item.id)
              }
            >
              <Text
                style={[
                  styles.categoryText,
                  categoryId === item.id &&
                    styles.categoryTextActive,
                ]}
              >
                {item.name}
              </Text>
            </TouchableOpacity>
          ))}
        </View>

        <Text style={styles.label}>
          Complaint Title
        </Text>

        <TextInput
          style={styles.input}
          placeholder="Enter complaint title"
          value={title}
          onChangeText={setTitle}
        />

        <Text style={styles.label}>
          Complaint Description
        </Text>

        <TextInput
          style={styles.textArea}
          multiline
          placeholder="Describe your complaint..."
          textAlignVertical="top"
          value={description}
          onChangeText={setDescription}
            
          
        />

        {sentiment && (
          <View
            style={styles.sentimentCard}
          >
            <Text
              style={
                styles.sentimentTitle
              }
            >
              Automatic Analysis
            </Text>

            <View
              style={styles.analysisRow}
            >
              <Text>Sentiment</Text>

              <Text
                style={
                  styles.analysisValue
                }
              >
                {sentiment.label}
              </Text>
            </View>

            <View
              style={styles.analysisRow}
            >
              <Text>Score</Text>

              <Text
                style={
                  styles.analysisValue
                }
              >
                {sentiment.score}
              </Text>
            </View>

            <View
              style={styles.analysisRow}
            >
              <Text>Urgency</Text>

              <Text
                style={
                  styles.analysisValue
                }
              >
                {urgency}
              </Text>
            </View>
          </View>
        )}

        <Text style={styles.label}>
          Evidence (Optional)
        </Text>

        <View style={styles.fileBox}>
          <TouchableOpacity
            style={styles.fileBtn}
            onPress={pickImage}
          >
            <Text
              style={
                styles.fileBtnText
              }
            >
              Pick Image
            </Text>
          </TouchableOpacity>

          <TouchableOpacity
            style={styles.fileBtn}
            onPress={pickDocument}
          >
            <Text
              style={
                styles.fileBtnText
              }
            >
              Pick File
            </Text>
          </TouchableOpacity>
        </View>

        {file && (
          <View
            style={{
              marginTop: 12,
            }}
          >
            {file.uri?.match(
              /\.(jpg|jpeg|png)$/i
            ) && (
              <Image
                source={{
                  uri: file.uri,
                }}
                style={{
                  width: 120,
                  height: 120,
                  borderRadius: 10,
                  marginBottom: 10,
                }}
              />
            )}

            <Text
              style={{
                color: '#666',
              }}
            >
              Selected:
              {' '}
              {file.name ??
                'Attachment'}
            </Text>
          </View>
        )}

        <View
          style={
            styles.anonymousContainer
          }
        >
          <View>
            <Text
              style={
                styles.anonymousTitle
              }
            >
              Submit Anonymously
            </Text>

            <Text
              style={
                styles.anonymousSubtitle
              }
            >
              Hide your identity
              from staff
            </Text>
          </View>

          <Switch
            value={anonymous}
            onValueChange={
              setAnonymous
            }
          />
        </View>

        <TouchableOpacity
          disabled={loading}
          style={[
            styles.submitButton,
            loading && {
              opacity: 0.7,
            },
          ]}
          onPress={handleSubmit}
        >
          {loading ? (
            <ActivityIndicator
              color="#fff"
            />
          ) : (
            <Text
              style={
                styles.submitButtonText
              }
            >
              Submit Complaint
            </Text>
          )}
        </TouchableOpacity>
      </ScrollView>
    </KeyboardAvoidingView>
  </View>
);
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f8f8f8',
  },
  content: {
    padding: 20,
    paddingBottom: 40,
  },
  pageTitle: {
    fontSize: 24,
    fontWeight: '700',
    marginBottom: 12,
    color: '#222',
  },
  subtitle: {
    fontSize: 14,
    color: '#555',
    marginBottom: 20,
  },
  label: {
    fontSize: 14,
    fontWeight: '600',
    marginBottom: 8,
    color: '#333',
  },
  categoryContainer: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    marginBottom: 20,
  },
  categoryCard: {
    paddingVertical: 10,
    paddingHorizontal: 14,
    borderRadius: 10,
    backgroundColor: '#e5e5e5',
    marginRight: 10,
    marginBottom: 10,
  },
  categoryCardActive: {
    backgroundColor: '#007bff',
  },
  categoryText: {
    color: '#333',
    fontSize: 14,
  },
  categoryTextActive: {
    color: '#fff',
  },
  input: {
    backgroundColor: '#fff',
    borderRadius: 10,
    padding: 12,
    marginBottom: 16,
    borderWidth: 1,
    borderColor: '#ddd',
  },
  textArea: {
    backgroundColor: '#fff',
    borderRadius: 10,
    padding: 12,
    minHeight: 140,
    borderWidth: 1,
    borderColor: '#ddd',
    marginBottom: 16,
  },
  sentimentCard: {
    backgroundColor: '#fff',
    borderRadius: 10,
    padding: 14,
    marginBottom: 16,
    borderWidth: 1,
    borderColor: '#e0e0e0',
  },
  sentimentTitle: {
    fontWeight: '700',
    marginBottom: 10,
    color: '#222',
  },
  analysisRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    marginBottom: 8,
  },
  analysisValue: {
    fontWeight: '700',
    color: '#111',
  },
  fileBox: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    marginBottom: 16,
  },
  fileBtn: {
    flex: 1,
    backgroundColor: '#007bff',
    paddingVertical: 12,
    borderRadius: 10,
    marginRight: 10,
  },
  fileBtnText: {
    color: '#fff',
    textAlign: 'center',
    fontWeight: '600',
  },
  anonymousContainer: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 24,
  },
  anonymousTitle: {
    fontSize: 16,
    fontWeight: '700',
    color: '#222',
  },
  anonymousSubtitle: {
    color: '#666',
  },
  submitButton: {
    backgroundColor: '#007bff',
    paddingVertical: 10,
    borderRadius: 8,
    alignItems: 'center',
    marginBottom: 20,
  },
  submitButtonText: {
    color: '#fff',
    fontWeight: '700',
    fontSize: 14,
  },
});