# Advent of Code 🎄

A home for my Advent of Code solutions :)


## Setup

Make sure PHP and Composer are installed. From the repository root, run:

```sh
composer install
```

This generates the autoloader used by the runner. The `vendor/` directory is
generated locally and is not included in the repository.

## Creating a day

Create a solution template and empty input files with:

```sh
php exec.php create 2025 1
```

This creates `2025/01/Solution.php`, `input.txt`, and `test.txt`. Existing
files are left unchanged.

## Running a solution

Each day lives in its own folder under its year, with a `Solution.php` and
input files such as `test.txt` and `input.txt` (Input files are not included as per the aoc request)

Run a day with PHP from the repository root:

```sh
php exec.php run 2025 1
```

By default, the runner uses `test.txt`. Pass another input name (without the
`.txt` extension) to use a different file:

```sh
php exec.php run 2025 1 input
```

The runner prints answers for both puzzle parts along with their runtimes.
The original `php exec.php 2025 1` syntax also works. Run
`php exec.php help` to list available commands.
