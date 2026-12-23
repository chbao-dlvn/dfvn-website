(() => {
    'use strict'

    const getStoredTheme = () => localStorage.getItem('theme')
    const setStoredTheme = theme => localStorage.setItem('theme', theme)

    const getPreferredTheme = () => {
        const storedTheme = getStoredTheme()
        if (storedTheme) {
        return storedTheme
        }

        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
    }

    const setTheme = theme => {
        if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        document.documentElement.setAttribute('data-bs-theme', 'dark')
        } else {
        document.documentElement.setAttribute('data-bs-theme', theme)
        }
    }

    setTheme(getPreferredTheme())

    const showActiveTheme = (theme, focus = false) => {}

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        const storedTheme = getStoredTheme()
        if (storedTheme !== 'light' && storedTheme !== 'dark') {
        setTheme(getPreferredTheme())
        }
    })

    window.addEventListener('DOMContentLoaded', () => {
            showActiveTheme(getPreferredTheme())

            let storedTheme = getStoredTheme()
            const toggleDarkMode = document.getElementById('dark_mode_checkbox')
            const switchModeLabel = document.getElementById('switch_mode_label')
            const switchModeBall = document.getElementById('ball')

            const toggleDarkMode_mobile = document.getElementById('dark_mode_checkbox_mobile')
            const switchModeLabel_mobile = document.getElementById('switch_mode_label_mobile')
            const switchModeBall_mobile = document.getElementById('ball_mobile')

            if(storedTheme == null){
                storedTheme =  window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }

            if(storedTheme == 'light'){
                toggleDarkMode.checked = 0;
                switchModeLabel.classList.remove("dark");
                switchModeBall.classList.remove("dark");

                toggleDarkMode_mobile.checked = 0;
                switchModeLabel_mobile.classList.remove("dark");
                switchModeBall_mobile.classList.remove("dark");
            }
            else{
                toggleDarkMode.checked = 1;
                switchModeLabel.classList.add("dark");
                switchModeBall.classList.add("dark");

                toggleDarkMode_mobile.checked = 1;
                switchModeLabel_mobile.classList.add("dark");
                switchModeBall_mobile.classList.add("dark");
            }


            document.querySelectorAll('[data-bs-theme-value]')
            .forEach(toggle => {
                toggle.addEventListener('click', () => {
                const theme = toggle.getAttribute('data-bs-theme-value')
                setStoredTheme(theme)
                setTheme(theme)
                showActiveTheme(theme, true)
                })
            })

            toggleDarkMode.addEventListener('change', () => {
                let theme = '';
                if(toggleDarkMode.checked){
                    theme = 'dark';
                    switchModeLabel.classList.add("dark");
                    switchModeBall.classList.add("dark");
                }
                else{
                    theme = 'light';
                    switchModeLabel.classList.remove("dark");
                    switchModeBall.classList.remove("dark");
                }
                setStoredTheme(theme)
                setTheme(theme)
                showActiveTheme(theme, true)
            })

            toggleDarkMode_mobile.addEventListener('change', () => {
                let theme = '';
                if(toggleDarkMode_mobile.checked){
                    theme = 'dark';
                    switchModeLabel_mobile.classList.add("dark");
                    switchModeBall_mobile.classList.add("dark");
                }
                else{
                    theme = 'light';
                    switchModeLabel_mobile.classList.remove("dark");
                    switchModeBall_mobile.classList.remove("dark");
                }
                setStoredTheme(theme)
                setTheme(theme)
                showActiveTheme(theme, true)
            })

        })
    })()
