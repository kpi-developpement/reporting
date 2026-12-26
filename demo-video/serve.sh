#!/usr/bin/env bash
cd "$DEMO_APP/public" && PHP_CLI_SERVER_WORKERS=4 nohup php -d upload_max_filesize=64M -d post_max_size=80M -d memory_limit=2G -d max_execution_time=0 -S 127.0.0.1:8000 -t . ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php >/tmp/serve.log 2>&1 &
for i in $(seq 40); do curl -fs -o /dev/null http://127.0.0.1:8000/up && exit 0; sleep .5; done; tail -20 /tmp/serve.log; exit 1
