# VHS Rental APP

## Requirements

* Docker
* TMBD api key
* Open AI api secret key

## App settings

The TMDB api key can be found at [https://www.themoviedb.org/settings/api](https://www.themoviedb.org/settings/api).  
The Open AI key can be found at [https://platform.openai.com/api-keys](https://platform.openai.com/api-keys).  

Set the values for the `OPENAI_KEY` and `TMDB_KEY` variables in the `.env` file.

## Running the app

Run the following commands.

```
docker run compose up -d && docker exec -it vhs ./artisan migrate --seed
cd {project_path} && docker run --rm -v .:/app -w /app node:20 npm run setup
```

Open [http://localhost:8000/login](http://localhost:8000/login) on your browser.
