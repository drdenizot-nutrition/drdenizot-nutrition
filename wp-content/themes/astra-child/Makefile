.PHONY: install build watch clean help

install:
# npm install
	npm ci 
# $ npm pkg set 'scripts.build=sass scss/style.scss assets/css/style.css --style=expanded --no-source-map'
# $ npm pkg set 'scripts.watch=sass --watch scss/style.scss:assets/css/style.css --style=expanded --no-source-map'

build:
# npx sass scss/style.scss assets/css/style.css --style=expanded --no-source-map
	npm run build

watch:
# npx sass --watch scss/style.scss:assets/css/style.css --style=expanded --no-source-map
	npm run watch

clean:
	rm -f assets/css/style.css

help:
	@echo "install - Install dependencies"
	@echo "build   - Compile SCSS"
	@echo "watch   - Watch SCSS changes"
	@echo "clean   - Remove compiled CSS"
	@echo "help    - Show available commands"
