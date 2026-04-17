import React, { useContext } from "react";
import Word from "./Word";
import { DataContext } from "../contexts/DataContext";

export default function Words() {
	const { loading, wordsOfTheme1 } = useContext(DataContext);

	if (loading) return <div>töltés</div>;
	return (
		<div className="Words">
			<div className="Words-header">
				<h3>ANGOL</h3>
				<h3>MAGYAR</h3>
				<h3>Visszajelszés</h3>
			</div>
			{wordsOfTheme1.map((word, index) => (
				<Word key={index} word={word}></Word>
			))}
		</div>
	);
}
