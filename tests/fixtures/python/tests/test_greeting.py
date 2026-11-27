from greeting import greet


def test_greet_names_the_person() -> None:
    assert greet("Ada") == "Bonjour Ada"
