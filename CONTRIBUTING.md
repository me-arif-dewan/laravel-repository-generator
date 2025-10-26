# Contributing

Contributions are welcome and will be fully credited.

## Pull Requests

- **Add tests!** - Your patch won't be accepted if it doesn't have tests.
- **Document any change in behaviour** - Make sure the `README.md` and any other relevant documentation are kept up-to-date.
- **Consider our release cycle** - We follow [SemVer v2.0.0](http://semver.org/).
- **One pull request per feature** - If you want to do more than one thing, send multiple pull requests.
- **Send coherent history** - Make sure each individual commit in your pull request is meaningful.

## Coding Standards

Run PHP CS Fixer before committing:
```bash
composer format
```

## Running Tests
```bash
composer test
```

## Running Static Analysis
```bash
composer analyse
```

## Commit Message Guidelines

We follow [Conventional Commits](https://www.conventionalcommits.org/):

## Types

- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation changes
- `style`: Code style changes (formatting)
- `refactor`: Code refactoring
- `test`: Adding or updating tests
- `chore`: Maintenance tasks
- `perf`: Performance improvements
- `ci`: CI/CD changes
- `build`: Build system changes

## Examples

```bash
feat: add support for multiple interface implementation
fix: resolve namespace collision in class resolver
docs: update README with advanced usage examples
test: add unit tests for method extractor
```

## Development Workflow
1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Make your changes
4. Run tests (`composer test`)
5. Run static analysis (`composer analyse`)
6. Format code (`composer format`)
7. Commit your changes (`git commit -m 'feat: add amazing feature'`)
8. Push to branch (`git push origin feature/amazing-feature`)
9. Open a Pull Request
