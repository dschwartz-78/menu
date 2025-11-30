#!/bin/bash
# Add a property at the end of each yaml file :

for file in data/sarah_drinks/*.yaml; do
    printf "for_guests: true\n" >> "$file"
done
