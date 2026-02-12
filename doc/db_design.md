# Database Schema

## projects

id, bigIncrements
name, varchar(150)
slug, varchar(150), unique
created_at, timestamp
updated_at, timestamp

## environments

id, bigIncrements
project_id, unsignedBigInteger, index, foreign → projects.id cascade
name, varchar(50), index
created_at, timestamp
updated_at, timestamp
Unique:
project_id + name

## error_signatures

id, bigIncrements
project_id, unsignedBigInteger, index, foreign → projects.id cascade
environment_id, unsignedBigInteger, index, foreign → environments.id cascade
fingerprint_hash, varchar(64), index
exception_class, varchar(150), index
normalized_message, text
example_file, varchar(255), nullable
example_line, integer, nullable
example_stacktrace, longText, nullable
first_seen_at, timestamp, index
last_seen_at, timestamp, index
total_occurrences, unsignedBigInteger, default 0
status, varchar(30), default 'new', index
created_at, timestamp
updated_at, timestamp
Unique:
project_id + environment_id + fingerprint_hash

## error_occurrences

id, bigIncrements
signature_id, unsignedBigInteger, index, foreign → error_signatures.id cascade
occurred_at, timestamp, index
file, varchar(255), nullable
line, integer, nullable
raw_message, text, nullable
stacktrace, longText, nullable
request_url, varchar(255), nullable
http_method, varchar(10), nullable
user_id, varchar(100), nullable
created_at, timestamp
Index tambahan:
signature_id + occurred_at

## daily_error_stats

id, bigIncrements
signature_id, unsignedBigInteger, index, foreign → error_signatures.id cascade
date, date, index
total, unsignedInteger, default 0
created_at, timestamp
updated_at, timestamp
Unique:
signature_id + date

## ingestion_states

id, bigIncrements
project_id, unsignedBigInteger, index, foreign → projects.id cascade
environment_id, unsignedBigInteger, index, foreign → environments.id cascade
file_path, varchar(255)
last_offset, unsignedBigInteger, default 0
last_read_at, timestamp, nullable
created_at, timestamp
updated_at, timestamp
Unique:
project_id + environment_id + file_path
