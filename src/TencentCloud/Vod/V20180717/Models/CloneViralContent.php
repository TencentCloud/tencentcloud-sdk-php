<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 爆款复刻内容/风格参数。
 *
 * @method string getUserPrompt() 获取<p>自定义提示词，对生成视频的要求。</p>
 * @method void setUserPrompt(string $UserPrompt) 设置<p>自定义提示词，对生成视频的要求。</p>
 * @method string getLanguage() 获取<p>生成视频的目标语言。</p><p>枚举值：</p><ul><li>zh： 中文。</li><li>en： 英文。</li><li>ja： 日文。</li><li>ko： 韩文。</li><li>es： 西班牙文。</li><li>pt： 葡萄牙文。</li><li>instrumental： 纯音乐无口播。</li></ul><p>默认值：不指定。</p>
 * @method void setLanguage(string $Language) 设置<p>生成视频的目标语言。</p><p>枚举值：</p><ul><li>zh： 中文。</li><li>en： 英文。</li><li>ja： 日文。</li><li>ko： 韩文。</li><li>es： 西班牙文。</li><li>pt： 葡萄牙文。</li><li>instrumental： 纯音乐无口播。</li></ul><p>默认值：不指定。</p>
 * @method string getMarket() 获取<p>目标市场。</p><p>枚举值：</p><ul><li>north_america： 北美。</li><li>europe： 欧洲。</li><li>china： 中国。</li><li>japan： 日本。</li><li>korea： 韩国。</li><li>sea： 东南亚。</li><li>brazil： 巴西。</li></ul><p>默认值：不指定。</p>
 * @method void setMarket(string $Market) 设置<p>目标市场。</p><p>枚举值：</p><ul><li>north_america： 北美。</li><li>europe： 欧洲。</li><li>china： 中国。</li><li>japan： 日本。</li><li>korea： 韩国。</li><li>sea： 东南亚。</li><li>brazil： 巴西。</li></ul><p>默认值：不指定。</p>
 * @method string getFissionLevel() 获取<p>裂变程度。</p><p>枚举值：</p><ul><li>exact： 精准1:1复刻。</li><li>low： 低。</li><li>medium： 中等。</li><li>high： 高。</li></ul>
 * @method void setFissionLevel(string $FissionLevel) 设置<p>裂变程度。</p><p>枚举值：</p><ul><li>exact： 精准1:1复刻。</li><li>low： 低。</li><li>medium： 中等。</li><li>high： 高。</li></ul>
 */
class CloneViralContent extends AbstractModel
{
    /**
     * @var string <p>自定义提示词，对生成视频的要求。</p>
     */
    public $UserPrompt;

    /**
     * @var string <p>生成视频的目标语言。</p><p>枚举值：</p><ul><li>zh： 中文。</li><li>en： 英文。</li><li>ja： 日文。</li><li>ko： 韩文。</li><li>es： 西班牙文。</li><li>pt： 葡萄牙文。</li><li>instrumental： 纯音乐无口播。</li></ul><p>默认值：不指定。</p>
     */
    public $Language;

    /**
     * @var string <p>目标市场。</p><p>枚举值：</p><ul><li>north_america： 北美。</li><li>europe： 欧洲。</li><li>china： 中国。</li><li>japan： 日本。</li><li>korea： 韩国。</li><li>sea： 东南亚。</li><li>brazil： 巴西。</li></ul><p>默认值：不指定。</p>
     */
    public $Market;

    /**
     * @var string <p>裂变程度。</p><p>枚举值：</p><ul><li>exact： 精准1:1复刻。</li><li>low： 低。</li><li>medium： 中等。</li><li>high： 高。</li></ul>
     */
    public $FissionLevel;

    /**
     * @param string $UserPrompt <p>自定义提示词，对生成视频的要求。</p>
     * @param string $Language <p>生成视频的目标语言。</p><p>枚举值：</p><ul><li>zh： 中文。</li><li>en： 英文。</li><li>ja： 日文。</li><li>ko： 韩文。</li><li>es： 西班牙文。</li><li>pt： 葡萄牙文。</li><li>instrumental： 纯音乐无口播。</li></ul><p>默认值：不指定。</p>
     * @param string $Market <p>目标市场。</p><p>枚举值：</p><ul><li>north_america： 北美。</li><li>europe： 欧洲。</li><li>china： 中国。</li><li>japan： 日本。</li><li>korea： 韩国。</li><li>sea： 东南亚。</li><li>brazil： 巴西。</li></ul><p>默认值：不指定。</p>
     * @param string $FissionLevel <p>裂变程度。</p><p>枚举值：</p><ul><li>exact： 精准1:1复刻。</li><li>low： 低。</li><li>medium： 中等。</li><li>high： 高。</li></ul>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("UserPrompt",$param) and $param["UserPrompt"] !== null) {
            $this->UserPrompt = $param["UserPrompt"];
        }

        if (array_key_exists("Language",$param) and $param["Language"] !== null) {
            $this->Language = $param["Language"];
        }

        if (array_key_exists("Market",$param) and $param["Market"] !== null) {
            $this->Market = $param["Market"];
        }

        if (array_key_exists("FissionLevel",$param) and $param["FissionLevel"] !== null) {
            $this->FissionLevel = $param["FissionLevel"];
        }
    }
}
