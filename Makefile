.PHONY: test run install

install:
	pip install -e .

test:
	PYTHONPATH=src python -m unittest discover -s checks -v

run:
	python -m the_finals_tool_2026 --list
# hpy2-3eec
