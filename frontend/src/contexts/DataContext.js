import React, { createContext, useState, useEffect } from "react";
import axios from "axios";

export const DataContext = createContext();

export const DataProvider = ({ children }) => {
	const [words, setWords] = useState([]);
	const [wordsOfTheme1, setWordsOfTheme1] = useState([]);
	const [wordsOfTheme2, setWordsOfTheme2] = useState([]);
	const [wordsOfTheme3, setWordsOfTheme3] = useState([]);
	const [themes, setThemes] = useState([]);

	useEffect(() => {
		Promise.all([getWords(), getWordsOfTheme(1), getWordsOfTheme(2), getWordsOfTheme(3), getThemes()]).then(
			([wordsData, wordsOfTheme1Data, wordsOfTheme2Data, wordsOfTheme3Data, themesData]) => {
				setWords(wordsData);
				setWordsOfTheme1(wordsOfTheme1Data);
				setWordsOfTheme2(wordsOfTheme2Data);
				setWordsOfTheme3(wordsOfTheme3Data);
				setThemes(themesData);
			},
		);
	}, []);

	function getWords() {
		return axios.get("http://localhost:8000/api/words");
	}
	function getWordsOfTheme(themeId) {
		return axios.get(`http://localhost:8000/api/words-of/${themeId}`);
	}
	function getThemes() {
		return axios.get("http://localhost:8000/api/themes");
	}

	return (
		<DataContext.Provider
			value={{
				getWords,
				getWordsOfTheme,
				getThemes,
			}}
		>
			{children}
		</DataContext.Provider>
	);
};
