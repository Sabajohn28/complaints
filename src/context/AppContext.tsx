import React, { createContext, useContext, useState, useEffect } from 'react';
import { getUserData } from '../storage/auth';
import { LightTheme, DarkTheme } from '../theme/colors';

const AppContext = createContext<any>(null);

export const AppProvider = ({ children }: any) => {
  const [user, setUser] = useState<any>(null);
  const [darkMode, setDarkMode] = useState(false);
  const theme = darkMode ? DarkTheme : LightTheme;

  useEffect(() => {
    loadUser();
  }, []);

  const loadUser = async () => {
    const data = await getUserData();
    setUser(data);
  };

  const toggleDarkMode = () => {
    setDarkMode((prev: boolean) => !prev);
  };

  return (
    <AppContext.Provider
      value={{
        user,
        setUser,
        darkMode,
        toggleDarkMode,
        theme,
      }}
    >
      {children}
    </AppContext.Provider>
  );
};

export const useApp = () => useContext(AppContext);