FROM mysql:8.3
LABEL maintainer "ucan"

COPY ./docker/mysql/mysql.cnf /etc/mysql/conf.d/mysql.cnf
RUN set -eux && \
  mkdir /var/lib/mysql-files
