# Web App PHP + MySQL con Docker Compose
Questo progetto è un esempio di ambiente multi-servizio realizzato con **Docker Compose**, composto da:

- **Web**: server PHP + Apache, con un piccolo sito che verifica la connessione al database.
- **DB**: MySQL, con volume persistente e healthcheck per garantire l'avvio corretto del servizio web.

---

## Struttura cartelle

m340-docker/<br/> 
├── .env<br/>
├── Dockerfile<br/>
├── docker-compose.yaml<br/>
├── README.md<br/>
├── docker-entrypoint-initdb.d/<br/>
│ └── init.sql<br/>
└── src/<br/>
└── index.php

---

## Variabili `.env`

```env
DB_HOST=db
DB_NAME=appdb
DB_USER=appuser
DB_PASS=apppassword

WEB_PORT=8080
MYSQL_VERSION=8.0
PHP_VERSION=8.2
```

---

## Avvio del progetto
Aprire PowerShell nella cartella del progetto e lanciare:

```powershell
docker compose up -d --build
docker ps
```
Controlla che i container web.m340 e db.m340 siano avviati.

Apri il browser su http://localhost:8080 per verificare la connessione al database.

---

## Confronto Docker Compose vs Vagrant

| Aspetto | Docker Compose | Vagrant |
|---------|----------------|---------|
| Semplicità d’uso | Un unico file `.yaml` + `.env`, gestione variabili semplice | Vagrantfile + provisioning script, più complesso e verboso |
| Uso risorse | Contenitori condividono kernel → consumo CPU/RAM basso | VM complete → consumo CPU/RAM elevato |
| Spazio disco | Layer Docker + volume → occupazione ridotta | VM separate → occupano più spazio |
| Tempi di avvio | 5–15 secondi per tutti i container | 2–5 minuti per due VM |
| Provisioning / dati | Volume persistente e script SQL per fresh instance | Synced folder + provisioning shell script, più error-prone |
| Rete | Network Docker automatica, facile collegare servizi | IP statici manuali e configurazioni più complesse |


---

## Conclusioni

Docker Compos risulta più semplice, veloce e meno dispendioso per quanto riguarda le risorse.
Personalmente l'ho preferito a Vagrant