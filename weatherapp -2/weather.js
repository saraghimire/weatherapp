const apiKey ='824cb4f7f40ed09caf190cd65b4e7fed';

document.getElementById('city-btn').addEventListener('click', () => {
  //  const input = document.getElementById('cityInput').value.trim();
        const input = document.getElementById('city-input').value.trim();
        const city = input || 'Lahan'; 

        if (city) {
        fetchWeatherData(city);
    } else {
        alert("Please enter a city name.");
    }
});


async function fetchWeatherData(city)
{
    const apiUrl =`https://api.openweathermap.org/data/2.5/weather?q=${city}&appid=${apiKey}&units=metric`;
    try{
        const response = await fetch(apiUrl);
        const data = await response.json();
        if(response.ok)
        {
            weatherShow(data);
        }
        else
        {
            alert('city not found')
        }
        }
    catch(err)
    {
        console.log('error fetching weather data',err);
    }
    
}

function weatherShow(data) {
	document.getElementById('city-name').textContent=data.name;
    document.getElementById('date').textContent = moment().format('MMMM Do YYYY, h:mm:ss a');
    document.getElementById('temperature').textContent = `${data.main.temp}°C`;
    document.getElementById('description').textContent = data.weather[0].description;
    document.getElementById('pressure').textContent=`pressure: ${data.main.pressure} hPa`;
    document.getElementById('humidity').textContent=`humidity: ${data.main.humidity}%`;
    document.getElementById('wind-speed').textContent = `Wind Speed: ${data.wind.speed} m/s`;
    document.getElementById('weather-icon').src = `https://openweathermap.org/img/wn/${data.weather[0].icon}@2x.png`;
   
    document.getElementById('weather-info').classList.add('visible');
}
window.addEventListener('load',()=>{
    fetchWeatherData('Lahan');
});


