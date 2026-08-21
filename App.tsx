import { AppProvider } from './src/context/AppContext';
import AppNavigator from './src/students/navigation/AppNavigator';

export default function App() {
  return (
    <AppProvider>
      <AppNavigator />
    </AppProvider>
  );
}