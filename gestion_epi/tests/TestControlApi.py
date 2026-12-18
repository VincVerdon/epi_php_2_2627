
import requests

BASE_URL = (
    "http://localhost/dev/epi_php_2_2627/"
    "gestion_epi/www/api/controls"
)

KEY = "1-10-2026-12-21"

control = {
    "id_user": 1,
    "id_material": 10,
    "date": "2026-12-21",
    "report": "Python API test",
    "is_exceptional": False
}


def check(response, expected_status):
    if response.status_code != expected_status:
        raise RuntimeError(
            f"Expected {expected_status}, "
            f"received {response.status_code}: "
            f"{response.text}"
        )


# GET ALL
response = requests.get(BASE_URL, timeout=10)
check(response, 200)

controls = response.json()

assert isinstance(controls, list)

print("GET ALL: OK")


# GET ONE
response = requests.get(
    BASE_URL + "/1-10-2026-12-18",
    timeout=10
)

check(response, 200)

assert isinstance(response.json(), dict)

print("GET ONE: OK")


# Verify that the test control does not exist
response = requests.get(
    BASE_URL + "/" + KEY,
    timeout=10
)

check(response, 404)

created = False

try:

    # POST
    response = requests.post(
        BASE_URL,
        json=control,
        timeout=10
    )

    check(response, 201)
    created = True

    assert response.json() == control

    print("POST: OK")


    # PUT
    updated_data = {
        "report": "Updated from Python",
        "is_exceptional": True
    }

    response = requests.put(
        BASE_URL + "/" + KEY,
        json=updated_data,
        timeout=10
    )

    check(response, 200)

    print("PUT: OK")


    # Verify the modification
    response = requests.get(
        BASE_URL + "/" + KEY,
        timeout=10
    )

    check(response, 200)

    result = response.json()

    assert result["report"] == "Updated from Python"
    assert result["is_exceptional"] is True

    print("UPDATE VERIFICATION: OK")


finally:

    # DELETE the temporary control
    if created:

        response = requests.delete(
            BASE_URL + "/" + KEY,
            timeout=10
        )

        check(response, 204)

        print("DELETE: OK")


# Verify the deletion
response = requests.get(
    BASE_URL + "/" + KEY,
    timeout=10
)

check(response, 404)

print("DELETE VERIFICATION: OK")

print("\nALL PYTHON API TESTS PASSED")
