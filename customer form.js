document.addEventListener("DOMContentLoaded", function () {
  const countrySelect = document.getElementById("country");
  const stateSelect = document.getElementById("state");

//Fetch country list from API
async function loadCountries() {
  const response = await fetch('https://countriesnow.space/api/v0.1/countries/positions');
  const data = await response.json();
  
  const countrySelect = document.getElementById("country");
  data.data.forEach(country => {
    const option = document.createElement("option");
	option.value = country.name;
	option.textContent = country.name;
	countrySelect.appendChild(option);
  });
}

//Fetch states based on chosen country
async function loadStates(countryName) {
  const response = await fetch('https://countriesnow.space/api/v0.1/countries/states', {
    method: 'POST',
	headers: { 'Content-Type': 'application/json' },
	body: JSON.stringify({ country: countryName })
  });
  
  const data = await response.json();
  const stateSelect = document.getElementById("state");
  stateSelect.innerHTML = '<option value=""></option>';
  
  data.data.states.forEach(state => {
    const option = document.createElement("option");
	option.value = state.name;
	option.textContent = state.name;
	stateSelect.appendChild(option);
  });
}

//Add event listener to country dropdown
document.getElementById("country").addEventListener("change", function () {
  const selectedCountry = this.value;
  if (selectedCountry) {
    loadStates(selectedCountry);
  }
});

//Initialize on page load
loadCountries();
});