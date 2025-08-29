eval `ssh-agent -s`
ssh-add -l
pwd
ssh ec2-user@ec2-34-203-121-131.compute-1.amazonaws.com '
   export WP_DEV_ROOT_PATH="'$WP_DEV_ROOT_PATH'";\
    export DB_NAME_DEV="'$DB_NAME_DEV'";\
    export DB_USER="'$DB_USER'";\
    export DB_PASS="'$DB_PASS'";\
    export WP_DEV_ROOT_URL="'$WP_DEV_ROOT_URL'";\
    export WP_LOCAL_URL="'$LOCAL_URL'";\

  if [ -d $WP_DEV_ROOT_PATH ]
  then
    ssh-add ~/.ssh/id_rsa
    echo "already Setup"  
    cd $WP_DEV_ROOT_PATH && git pull --rebase origin master  --progress ; \
    wp db export $WP_DEV_ROOT_PATH/db/server_db_backup.txt --path=$WP_DEV_ROOT_PATH; \
    echo "db backup done"; \  
    wp db import $WP_DEV_ROOT_PATH/db/db.txt --path=$WP_DEV_ROOT_PATH; \
    wp search-replace $WP_LOCAL_URL $WP_DEV_ROOT_URL --path=$WP_DEV_ROOT_PATH; \

  else

    echo "Setup" ;\
    export WP_DEV_ROOT_PATH="'$WP_DEV_ROOT_PATH'";\
    export DB_NAME_DEV="'$DB_NAME_DEV'";\
    export DB_USER="'$DB_USER'";\
    export DB_PASS="'$DB_PASS'";\
    export WP_DEV_ROOT_URL="'$WP_DEV_ROOT_URL'";\
    eval `ssh-agent -s`
    ssh-add ~/.ssh/id_rsa

    git clone git@bitbucket.org:itobuztech/tailtagblog.git $WP_DEV_ROOT_PATH --progress ; \

    wp core download --path=$WP_DEV_ROOT_PATH; \
    wp core config --dbname=$DB_NAME_DEV --dbuser=$DB_USER --dbpass=$DB_PASS --dbhost=localhost --path=$WP_DEV_ROOT_PATH; \
    wp db create --path=$WP_DEV_ROOT_PATH; \
    wp db import $WP_DEV_ROOT_PATH/db/db.txt --path=$WP_DEV_ROOT_PATH; \
    wp search-replace $WP_LOCAL_URL $WP_DEV_ROOT_URL --path=$WP_DEV_ROOT_PATH; \
  fi

  

  ';

