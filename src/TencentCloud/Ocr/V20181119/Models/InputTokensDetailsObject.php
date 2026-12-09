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
namespace TencentCloud\Ocr\V20181119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 用于统计token数
 *
 * @method integer getTextTokens() 获取<p>文本输入消耗的 token 数。</p>
 * @method void setTextTokens(integer $TextTokens) 设置<p>文本输入消耗的 token 数。</p>
 * @method integer getImageTokens() 获取<p>图片输入消耗的 token 数。</p>
 * @method void setImageTokens(integer $ImageTokens) 设置<p>图片输入消耗的 token 数。</p>
 * @method integer getVideoTokens() 获取<p>视频输入消耗的 token 数。</p>
 * @method void setVideoTokens(integer $VideoTokens) 设置<p>视频输入消耗的 token 数。</p>
 */
class InputTokensDetailsObject extends AbstractModel
{
    /**
     * @var integer <p>文本输入消耗的 token 数。</p>
     */
    public $TextTokens;

    /**
     * @var integer <p>图片输入消耗的 token 数。</p>
     */
    public $ImageTokens;

    /**
     * @var integer <p>视频输入消耗的 token 数。</p>
     */
    public $VideoTokens;

    /**
     * @param integer $TextTokens <p>文本输入消耗的 token 数。</p>
     * @param integer $ImageTokens <p>图片输入消耗的 token 数。</p>
     * @param integer $VideoTokens <p>视频输入消耗的 token 数。</p>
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
        if (array_key_exists("TextTokens",$param) and $param["TextTokens"] !== null) {
            $this->TextTokens = $param["TextTokens"];
        }

        if (array_key_exists("ImageTokens",$param) and $param["ImageTokens"] !== null) {
            $this->ImageTokens = $param["ImageTokens"];
        }

        if (array_key_exists("VideoTokens",$param) and $param["VideoTokens"] !== null) {
            $this->VideoTokens = $param["VideoTokens"];
        }
    }
}
