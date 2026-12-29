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
namespace TencentCloud\Live\V20180801\Models;
use TencentCloud\Common\AbstractModel;

/**
 * EnhanceAvatarEditingPrompt请求参数结构体
 *
 * @method string getChannelId() 获取<p>通道ID，这里是待编辑的直播流的源ID</p>
 * @method void setChannelId(string $ChannelId) 设置<p>通道ID，这里是待编辑的直播流的源ID</p>
 * @method string getPrompt() 获取<p>用户写的原始、口语化的编辑要求（自然语言），不是增强后的结果</p>
 * @method void setPrompt(string $Prompt) 设置<p>用户写的原始、口语化的编辑要求（自然语言），不是增强后的结果</p>
 * @method array getImageUrls() 获取<p>需要提示词增强的图片</p><p>最大只能支持两张</p>
 * @method void setImageUrls(array $ImageUrls) 设置<p>需要提示词增强的图片</p><p>最大只能支持两张</p>
 */
class EnhanceAvatarEditingPromptRequest extends AbstractModel
{
    /**
     * @var string <p>通道ID，这里是待编辑的直播流的源ID</p>
     */
    public $ChannelId;

    /**
     * @var string <p>用户写的原始、口语化的编辑要求（自然语言），不是增强后的结果</p>
     */
    public $Prompt;

    /**
     * @var array <p>需要提示词增强的图片</p><p>最大只能支持两张</p>
     */
    public $ImageUrls;

    /**
     * @param string $ChannelId <p>通道ID，这里是待编辑的直播流的源ID</p>
     * @param string $Prompt <p>用户写的原始、口语化的编辑要求（自然语言），不是增强后的结果</p>
     * @param array $ImageUrls <p>需要提示词增强的图片</p><p>最大只能支持两张</p>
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
        if (array_key_exists("ChannelId",$param) and $param["ChannelId"] !== null) {
            $this->ChannelId = $param["ChannelId"];
        }

        if (array_key_exists("Prompt",$param) and $param["Prompt"] !== null) {
            $this->Prompt = $param["Prompt"];
        }

        if (array_key_exists("ImageUrls",$param) and $param["ImageUrls"] !== null) {
            $this->ImageUrls = $param["ImageUrls"];
        }
    }
}
