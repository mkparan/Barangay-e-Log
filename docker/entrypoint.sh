#!/bin/sh
set -e

# Preflight validation: prevent starting with missing or placeholder credentials
# without ever printing credential values to logs.
check_required_var() {
    var_name="$1"
    eval "var_val=\${$var_name:-}"
    if [ -z "$var_val" ]; then
        echo "ERROR: Required environment variable $var_name is empty. Configure .env before starting." >&2
        exit 1
    fi
    case "$var_val" in
        REPLACE_WITH_*)
            echo "ERROR: $var_name still uses a REPLACE_WITH_ placeholder. Update .env before starting." >&2
            exit 1
            ;;
    esac
}

check_required_var "DB_NAME"
check_required_var "DB_USER"
check_required_var "DB_PASS"

exec docker-php-entrypoint "$@"
