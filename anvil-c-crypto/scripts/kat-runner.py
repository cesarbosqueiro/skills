import argparse
import json
import subprocess
from pathlib import Path


def check_vector(binary_path: str, vector: dict[str, str]) -> bool:
    process = subprocess.run(
        [binary_path, "encrypt", vector["key"], vector["nonce"], vector["plaintext"]],
        capture_output=True,
        text=True,
        timeout=10,
        check=False,
    )
    return process.returncode == 0 and process.stdout.strip().lower() == vector["expected_ciphertext"].lower()


def validate_vectors(raw_vectors: object) -> list[dict[str, str]]:
    if not isinstance(raw_vectors, list) or not raw_vectors:
        raise ValueError("Expected a nonempty list of public test vectors")
    vectors: list[dict[str, str]] = []
    required_fields = {"name", "key", "nonce", "plaintext", "expected_ciphertext"}
    for raw_vector in raw_vectors:
        if not isinstance(raw_vector, dict) or set(raw_vector) != required_fields:
            raise ValueError("Invalid vector fields")
        if not all(isinstance(field_value, str) for field_value in raw_vector.values()):
            raise ValueError("Vector fields must be strings")
        for field_name in required_fields - {"name"}:
            bytes.fromhex(raw_vector[field_name])
        vectors.append(raw_vector)
    return vectors


def run_vectors() -> int:
    argument_parser = argparse.ArgumentParser()
    argument_parser.add_argument("--binary", required=True)
    argument_parser.add_argument("--vectors", required=True)
    arguments = argument_parser.parse_args()
    try:
        vectors = validate_vectors(json.loads(Path(arguments.vectors).read_text(encoding="utf-8")))
        failures = 0
        for vector in vectors:
            passed = check_vector(arguments.binary, vector)
            print(f"{'PASS' if passed else 'FAIL'}: {vector['name']}")
            failures += not passed
        return int(failures != 0)
    except (OSError, ValueError, subprocess.TimeoutExpired) as failure:
        print(f"Vector validation failed: {failure}")
        return 1


if __name__ == "__main__":
    raise SystemExit(run_vectors())
