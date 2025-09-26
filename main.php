import heapq

from collections import deque

class TrieNode:

    def __init__(self):

        self.children = {}

        self.is_end = False

        self.frequency = 0

class Trie:

    def __init__(self):

        self.root = TrieNode()

    def insert(self, word, frequency):

        node = self.root

        for char in word:

            if char not in node.children:

                node.children[char] = TrieNode()

            node = node.children[char]

        node.is_end = True

        node.frequency = frequency

    def search(self, word):

        node = self.root

        for char in word:

            if char not in node.children:

                return False

            node = node.children[char]

        return node.is_end

    def autocomplete(self, prefix):

        node = self.root

        for char in prefix:

            if char not in node.children:

                return []

            node = node.children[char]

        heap = []

        stack = [(node, prefix)]

        while stack:

            current_node, current_prefix = stack.pop()

            if current_node.is_end:

                if len(heap) < 5:

                    heapq.heappush(heap, (current_node.frequency, current_prefix))

                else:

                    if current_node.frequency > heap[0][0]:

                        heapq.heapreplace(heap, (current_node.frequency, current_prefix))

            for char, child_node in current_node.children.items():

                stack.append((child_node, current_prefix + char))

        return [word for _, word in sorted(heap, reverse=True)]

class PriorityQueue:

    def __init__(self):

        self.vip = deque()

        self.normal = deque()

    def enqueue(self, request, priority):

        if priority == 1:

            self.vip.append(request)

        else:

            self.normal.append(request)

    def dequeue(self):

        if self.vip:

            return self.vip.popleft()

        elif self.normal:

            return self.normal.popleft()

        return None

def main():

    trie = Trie()

    words = {

        "apple": 10,

        "application": 5,

        "banana": 3,

        "book": 8,

        "binary": 1,

        "bee": 7,

        "bat": 4,

        "ball": 2

    }

    for word, freq in words.items():

        trie.insert(word, freq)

    queue = PriorityQueue()

    queue.enqueue(("app", 1), 1)

    queue.enqueue(("b", 0), 0)

    while True:

        request = queue.dequeue()

        if request is None:

            break

        prefix, priority = request

        results = trie.autocomplete(prefix)

        print(f"Priority={priority}, Prefix='{prefix}' → {results}")

if __name__ == "__main__":

    main()
