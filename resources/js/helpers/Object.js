Object.get = (object, key) => {
    return key.split('.').reduce(function(object, currentKey) {
        if (object && currentKey in object)
            return object[currentKey]
        else
            return undefined
    }, object);
}
