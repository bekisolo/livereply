<?php

namespace App\Services;

use App\Models\Comment;

class IntentScoringService
{
    private const HIGH_INTENT_KEYWORDS = [
        'en' => [
            'price', 'cost', 'buy', 'order', 'purchase', 'how much', 'interested',
            'contact', 'subscribe', 'book', 'reserve', 'discount', 'deal', 'pay',
            'shipping', 'available', 'stock', 'checkout', 'payment', 'invoice',
            'whatsapp', 'phone', 'email me', 'send me', 'dm me', 'link',
        ],
        'am' => [
            'ዋጋ', 'ዋጋው', 'ስንት', 'መግዛት', 'ግዢ', 'ፈላጊ', 'ያስፈልገኛል',
            'ያግኙኝ', 'ስልክ', 'ኢሜይል', 'ፓይመንት', 'ክፍያ', '_discount', 'ድርድር',
            'ቦታ', 'ያስይዙ', 'መረርዝ', 'ማስያዣ', 'አድራሻ', 'ለውጥ', 'ችላ',
        ],
        'zh' => [
            '价格', '多少钱', '买', '购买', '下单', '订购', '感兴趣', '联系',
            '手机', '电话', '邮箱', '微信', '支付宝', '付款', '发货', '库存',
            '优惠', '折扣', '预订', '预约', '地址', '想要', '需要', '报名',
        ],
    ];

    private const MEDIUM_INTENT_KEYWORDS = [
        'en' => [
            'nice', 'cool', 'love', 'want', 'need', 'tell me more', 'awesome',
            'great', 'amazing', 'beautiful', 'favorite', 'recommend', 'suggestion',
            'info', 'details', 'more', 'what is', 'how to', 'when', 'where',
        ],
        'am' => [
            'ልዩ', 'ጥሩ', 'ወደኛለሁ', 'ፈላጊ', 'ያስፈልገኛል', 'ብልጽግና',
            'መረጃ', 'ተጨማሪ', 'ስለ', 'እንዴት', 'መቼ', 'የት', 'ምን',
        ],
        'zh' => [
            '好看', '不错', '喜欢', '想要', '需要', '告诉我', '好棒', '漂亮',
            '推荐', '详情', '信息', '什么是', '怎么', '什么时候', '哪里', '多少',
        ],
    ];

    private const POSITIVE_KEYWORDS = [
        'en' => ['good', 'great', 'love', 'amazing', 'awesome', 'beautiful', 'perfect',
            'excellent', 'best', 'wonderful', 'fantastic', 'nice', 'cool', 'fire',
            'fire emoji', 'heart', 'thank', 'thanks'],
        'am' => ['ጥሩ', 'ልዩ', 'ወደኛለሁ', 'እንግዳ', 'ምስጋና', 'በጣም', 'አስደናቂ'],
        'zh' => ['好', '棒', '喜欢', '爱', '漂亮', '完美', '谢谢', '不错', '赞'],
    ];

    private const NEGATIVE_KEYWORDS = [
        'en' => ['bad', 'hate', 'terrible', 'worst', 'ugly', 'boring', 'fake',
            'scam', 'waste', 'disappointed', 'horrible', 'awful', 'poor'],
        'am' => ['መጥፎ', 'አልወድም', 'ሰRICT', 'ያልተስማማ', 'ችላ'],
        'zh' => ['差', '不好', '假', '骗', '垃圾', '讨厌', '难看', '失望', '无聊'],
    ];

    public function analyzeIntent(Comment $comment): array
    {
        $text = $comment->content;
        $language = $this->detectLanguage($text);
        $score = $this->scoreText($text, $language);
        $sentiment = $this->analyzeSentiment($text, $language);
        $keywords = $this->extractMatchedKeywords($text, $language);

        return [
            'score' => $score,
            'sentiment' => $sentiment,
            'language' => $language,
            'keywords' => $keywords,
        ];
    }

    public function scoreText(string $text, ?string $language = null): int
    {
        $lower = mb_strtolower($text);
        $detected = $language ?? $this->detectLanguage($lower);

        if ($this->isEmojiOnly($lower)) {
            return 5;
        }

        if (mb_strlen(trim($lower)) < 3) {
            return 10;
        }

        foreach (self::HIGH_INTENT_KEYWORDS[$detected] ?? [] as $keyword) {
            if (str_contains($lower, $keyword)) {
                return rand(80, 100);
            }
        }

        foreach (self::MEDIUM_INTENT_KEYWORDS[$detected] ?? [] as $keyword) {
            if (str_contains($lower, $keyword)) {
                return rand(40, 79);
            }
        }

        foreach (self::HIGH_INTENT_KEYWORDS as $lang => $keywords) {
            if ($lang === $detected) {
                continue;
            }

            foreach ($keywords as $keyword) {
                if (str_contains($lower, $keyword)) {
                    return rand(70, 95);
                }
            }
        }

        foreach (self::MEDIUM_INTENT_KEYWORDS as $lang => $keywords) {
            if ($lang === $detected) {
                continue;
            }

            foreach ($keywords as $keyword) {
                if (str_contains($lower, $keyword)) {
                    return rand(35, 65);
                }
            }
        }

        $wordCount = str_word_count($lower);

        if ($wordCount >= 5) {
            return rand(20, 40);
        }

        if ($wordCount >= 2) {
            return rand(10, 30);
        }

        return rand(0, 15);
    }

    public function detectLanguage(string $text): string
    {
        $lower = mb_strtolower($text);

        $chineseCharCount = preg_match_all('/[\x{4e00}-\x{9fff}]/u', $lower);
        if ($chineseCharCount > 0 && $chineseCharCount >= mb_strlen($lower) * 0.3) {
            return 'zh';
        }

        $amharicCharCount = preg_match_all('/[\x{1200}-\x{137F}]/u', $lower);
        if ($amharicCharCount > 0 && $amharicCharCount >= mb_strlen($lower) * 0.2) {
            return 'am';
        }

        return 'en';
    }

    public function matchKeywords(string $text, array $keywords): bool
    {
        $lower = mb_strtolower($text);

        foreach ($keywords as $keyword) {
            if (str_contains($lower, mb_strtolower($keyword))) {
                return true;
            }
        }

        return false;
    }

    public function analyzeSentiment(string $text, ?string $language = null): string
    {
        $detected = $language ?? $this->detectLanguage($text);
        $lower = mb_strtolower($text);

        $positiveCount = 0;
        $negativeCount = 0;

        foreach (self::POSITIVE_KEYWORDS as $lang => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($lower, $keyword)) {
                    $positiveCount++;
                }
            }
        }

        foreach (self::NEGATIVE_KEYWORDS as $lang => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($lower, $keyword)) {
                    $negativeCount++;
                }
            }
        }

        if ($positiveCount > $negativeCount) {
            return 'positive';
        }

        if ($negativeCount > $positiveCount) {
            return 'negative';
        }

        return 'neutral';
    }

    private function extractMatchedKeywords(string $text, string $language): array
    {
        $matched = [];
        $lower = mb_strtolower($text);

        $allKeywords = array_merge(
            self::HIGH_INTENT_KEYWORDS[$language] ?? [],
            self::MEDIUM_INTENT_KEYWORDS[$language] ?? []
        );

        foreach ($allKeywords as $keyword) {
            if (str_contains($lower, $keyword)) {
                $matched[] = $keyword;
            }
        }

        return $matched;
    }

    private function isEmojiOnly(string $text): bool
    {
        $stripped = preg_replace('/[\s\x{200D}\x{FE0F}]/u', '', $text);

        if (empty($stripped)) {
            return false;
        }

        $emojiPattern = '/^[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{1F1E0}-\x{1F1FF}\x{1F900}-\x{1F9FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}\x{2300}-\x{23FF}\x{2B50}\x{2B55}\x{203C}\x{2049}\x{2122}\x{2139}\x{2194}-\x{21AA}\x{231A}-\x{231B}\x{2328}\x{23CF}\x{23E9}-\x{23F3}\x{23F8}-\x{23FA}\x{25AA}-\x{25AB}\x{25B6}\x{25C0}\x{25FB}-\x{25FE}\x{2934}-\x{2935}\x{2938}-\x{293C}\x{295F}\x{299F}\x{29B7}-\x{29BE}\x{2B05}-\x{2B07}\x{2B1B}-\x{2B55}\x{3030}\x{303D}\x{3297}\x{3299}]+$/u';

        return (bool) preg_match($emojiPattern, $stripped);
    }
}
