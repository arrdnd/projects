# GITLAB ADMINISTRATION
Ini merupakan dokumentasi dari pengerjaan Lab Challange 1 di Course Gitlab Administration dari Platform Akademi Digital Nusantara ([ADINUSA](adinusa.id))

---

### SPESIFIKASI:
1. **pod-node01:**
   - OS: Ubuntu 22.04.5 LTS (Jammy Jellyfish)
   - Memory: 2 GB
   - Disk: 35 GB (/dev/sda)
   - Networking:
     - enp0s3: (Uplink)
       - Address: 10.1.1.10/24
       - Gateway: 10.1.1.1
       - DNS: 8.8.8.8, 8.8.4.4
     - enp0s10: (Akses SSH)
       - Address: 10.10.10.100/24
    - Installed:
      - Docker (29.9.1)

2. **pod-node01:**
   - OS: Ubuntu 22.04.5 LTS (Jammy Jellyfish)
   - Memory: 2 GB
   - Disk: 35 GB (/dev/sda)
   - Networking:
     - enp0s3: (Uplink)
       - Address: 10.1.1.20/24
       - Gateway: 10.1.1.1
       - DNS: 8.8.8.8, 8.8.4.4
     - enp0s10: (Akses SSH)
       - Address: 10.10.10.200/24
    - Installed:
      - Docker (29.9.1)

---

## Lab Challange 1

#### Questions
The Development team has created a php-based application. You as a DevOps Team how to make the application run in containers by applying CI/CD practices.

1. Run this lab on the pod `VM Pod-Node1`
2. Clone this repository [marketplace-source-code](https://gitlab.adinusa.id/bta-adinusa/marketplace-source-code)
3. Create a Repository:
**Name Project** : marketplace-username
**Visibility Level** : Private

4. Use the registry.adinusa.id repository in the Harbor registry to push image

5. Apply CI/CD Practices
   - This application requires a database and needs to import the database from `marketplace/database/marketplace.sql`
     - [Reference for import database](https://forums.docker.com/t/how-best-to-populate-a-mysql-database/66778/5)

   - Create Docker Image : `registry.adinusa.id/marketplace-repo/marketplace-username:challenge`

   - Push to Harbor Registry

   - Run the Application in the container and publish on port 8080

   - CI/CD must have the following reqruiments
   - The pipeline must contain the following stages: `build and push`, `deploy to staging`, and `deploy to production`

      - Ensure that the `deploy to staging` stage is run on `VM Pod-Node1`

      - Ensure that the `deploy to production` stage is run on `VM Pod-Node2`

    - All stages should be executed using a runner that uses Docker

    - The deploy to production stage **must not run automatically**. It should be **started manually by a person**. And once it starts, it **must succeed it’s not allowed to fail**

6. Make sure grading is only performed from VM Pod-Node1

Verifications
- Ensure Pipeline Passed Status
- Make sure the Docker Image has been saved in Harbor Registry
- Make sure the Application can be accessed on port 8080
- Use base image from harbor ex http, nginx, because dockerhub have limitations pulls image.

---

### PENGERJAAN

#### 1. Buat GitLab Repository;
- Akses https://gitlab.adinusa.id
- Klik `Project` --> `New Project` --> `Create Blank Project` --> 
  - Project Name: `marketplace-mohikhsanarr`
  - Namespaces: `mohikhsanarr` (Users)
  - Visibility Level: `Private`
  - Unchecklist "`Initialize repository with a README`"
  - Selebihnya biarkan default
  - Masukkan **ssh-key** dari **pod-node01** ke **profil gitlab**, agar bisa push repo lewat ssh

#### 2. Langkah Langkah pod-node01
- Clone Repository
```bash
git clone https://gitlab.adinusa.id/bta-adinusa/marketplace-source-code.git
```
- Masuk ke direktory
```bash
cd marketplace-source-code
```
- Tambahkan remote repository (repositoryyang kita buat diawal)
```bash
git remote add origin ssh://git@gitlab.adinusa.id:2222/mohikhsanarr/marketplace-mohikhsanarr.git 
```

#### 3. Buat file konfigurasi
Meliputi
- [Dockerfile](marketplace-source-code/Dockerfile) (Untuk build docker image )
- [docker-compose.yml](marketplace-source-code/docker-compose.yml) (Untuk deployment database dan web server0
- [.gitlab-ci.yml](marketplace-source-code/.gitlab-ci.yml) (Untuk CI/CD Pipeline menggunakan platform GitLab)

#### 1. [Dockerfile](marketplace-source-code/Dockerfile)
 ```yml
FROM php:7.4-apache

WORKDIR /var/www/html
COPY . .
RUN docker-php-ext-install mysqli
```
**Penjelasan**:
- **FROM php:7.4-apache** : Menggunakan base image php7.4-apache, karena image php7.4 ini sudah include web server apache, tanpa instalasi secara manual, dan apache bisa langung membaca file php, berbeda dengan nginx yang perlu mengkonfigurasi secara manua.
- **WORKDIR /var/www/html** : Set working directory ke /var/www/html agar file langsung bisa dibaca oleh konfigurasi apache.
- **COPY . .** :Copy file yang ada di dalam direktory [marketplace-source-code](marketplace-source-code), ke dalam working directory yang ada di dalam Dockerfile (/var/www/html).
- **RUN docker-php-ext-install mysql** : Menjalankan perintah `docker-php-ext-install` mysqli untuk mendownload extensi php `mysql`.

#### 2. [docker-compose.yml](marketplace-source-code/docker-compose.yml)
```yml
services:
  web:
    container_name: web-app
    image: registry.adinusa.id/marketplace-repo/marketplace-mohikhsanarr:challenge
    networks:
      - challenge-net
    ports:
      - "8080:80"
    depends_on:
      - db

  db:
    container_name: mysql-db
    image: registry.adinusa.id/btacademy/mysql:latest
    networks:
      - challenge-net
    environment:
      MYSQL_ROOT_PASSWORD: P@ssw0rd
      MYSQL_DATABASE: marketplace
      MYSQL_USER: marketuser
      MYSQL_PASSWORD: marketpass
    volumes:
      - db-data:/var/lib/mysql
      - ./database/marketplace.sql:/docker-entrypoint-initdb.d/marketplace.sql
networks:
  challenge-net:

volumes:
  db-data:
    name: mysql-challenge
```
**Penjelasan**:
- Docker compose ini deploy 2 container, yaitu `web`, dan `db`
- web:
  - Nama: web-app
  - image: pake image yang sudah di build [Dockerfile](marketplace-source-code/Dockerfile) (registry.adinusa.id/marketplace-repo/marketplace-mohikhsanarr:challenge)
  - Networks: challenge-net
  - Port: 8080 (Host) --> 80 (Container)
  - depends-on: Container ini menunggu container `db`
- db:
  - nama: mysql-db
  - image: mysql (registry.adinusa.id/btacademy/mysql:latest)
  - Networks: challenge-net
  - Environment:
    - MYSQL_ROOT_PASSWORD: Menambahkan root password
    - MYSQL_DATABASE: Menambahkan database
    - MYSQL_USER: Menambahkan user
    - MYSQL_PASSWORD: Memberi password ke user yang sudah dibuat
  - Volumes:
    - db-data:/var/lib/mysql : mount dir /var/www/html yang ada di direktory ke volume db-data
    - ./database/marketplace.sql:/docker-entrypoint-initdb-d/marketplace.sql : Mount file database agar bisa diiport ke container mysql 

#### 3. [.gitlab-ci.yml](marketplace-source-code/.gitlab-ci.yml)
```yml
stages:
  - build and push
  - deploy to staging
  - deploy to production

variables:
  WEB_IMAGE: registry.adinusa.id/marketplace-repo/marketplace-mohikhsanarr:challenge

build-and-push-image:
  stage: build and push
  image: registry.adinusa.id/btacademy/docker:latest
  script:
    - echo "$HARBOR_PASSWORD" | docker login registry.adinusa.id -u $HARBOR_USERNAME --password-stdin
    - docker build -f Dockerfile -t $WEB_IMAGE .
    - docker push $WEB_IMAGE
  only:
    - main
  tags:
    - runner-build

deploy-staging:
  stage: deploy to staging
  script:
    - echo "$HARBOR_PASSWORD" | docker login registry.adinusa.id -u $HARBOR_USERNAME --password-stdin
    - docker compose pull
    - docker compose down -v
    - docker compose up -d
  tags:
    - runner-node01

deploy-production:
  stage: deploy to production
  script:
    - echo "$HARBOR_PASSWORD" | docker login registry.adinusa.id -u $HARBOR_USERNAME --password-stdin
    - docker compose pull
    - docker compose down -v
    - docker compose up -d
  when: manual
  tags:
    - runner-node02
```
**Penjelasan**:
- Pipeline ini menjalankan 3 stage:
  - build and push:
    - Login registry
    - build image
    - push image ke registry

  - deploy to staging
    - Login registry
    - Menonaktifkan dan menghapus volume docker compose (-v) (hanya untuk pembelajaran)
    - Mengaktifkan dokcer compose dan menjalankan di latar belakang (-d)

  - deploy to production (manual)
    - Login registry
    - Menonaktifkan dan menghapus volume docker compose (-v) (hanya untuk pembelajaran)
    - Mengaktifkan dokcer compose dan menjalankan di latar belakang (-d)
    - Menggunakan `when: manual` agar pipeline berjalan jika di run secara manual
