import "./App.css";
import Words from "./components/Words";
import { DataProvider } from "./contexts/DataContext";

function App() {
	return (
		<div className="App">
			<DataProvider>
				<h2>Szótár</h2>
				<h1>Szavak</h1>
				<input placeholder={"válassz témát!"}></input>
                <Words></Words>
			</DataProvider>
		</div>
	);
}

export default App;
