import React from "react";

export default function Word(word) {
	return (
		<div className="Word">
			<h3>${word}</h3>
			<input></input>
			<div className="Word-visszajelzés"></div>
		</div>
	);
}
