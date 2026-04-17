import "./App.css";
import { DataProvider } from "./contexts/DataContext";

function App() {
	return (
		<div className="App">
			<DataProvider>
                <h2>Szótár</h2>
                <h1>Szavak</h1>
                <input>
                
                </input>
            </DataProvider>
		</div>
	);
}

export default App;
