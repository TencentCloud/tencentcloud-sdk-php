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
 * CreateAvatarEditingLive请求参数结构体
 *
 * @method string getChannelId() 获取<p>通道ID，这里是待编辑的直播流的源ID</p>
 * @method void setChannelId(string $ChannelId) 设置<p>通道ID，这里是待编辑的直播流的源ID</p>
 * @method string getImageUrl() 获取<p>各种编辑场景的参考图</p>
 * @method void setImageUrl(string $ImageUrl) 设置<p>各种编辑场景的参考图</p>
 * @method string getEditingType() 获取<p>支持的编辑类型</p><p>枚举值：</p><ul><li>style_transfer： 整体风格迁移</li><li>virtual_tryon： 虚拟试穿</li><li>subject_replacement： 主体替换</li><li>background_replacement： 背景替换</li></ul><p>默认值：style_transfer</p>
 * @method void setEditingType(string $EditingType) 设置<p>支持的编辑类型</p><p>枚举值：</p><ul><li>style_transfer： 整体风格迁移</li><li>virtual_tryon： 虚拟试穿</li><li>subject_replacement： 主体替换</li><li>background_replacement： 背景替换</li></ul><p>默认值：style_transfer</p>
 * @method string getPublishCdnUrl() 获取<p>转推给cdn的url地址</p>
 * @method void setPublishCdnUrl(string $PublishCdnUrl) 设置<p>转推给cdn的url地址</p>
 * @method string getModel() 获取<p>实时编辑模型</p><p>枚举值：</p><ul><li>V-avatar-s2： avatar-s2</li><li>V-avatar-s3： avatar-s3</li></ul><p>默认值：V-avatar-s2</p>
 * @method void setModel(string $Model) 设置<p>实时编辑模型</p><p>枚举值：</p><ul><li>V-avatar-s2： avatar-s2</li><li>V-avatar-s3： avatar-s3</li></ul><p>默认值：V-avatar-s2</p>
 * @method array getImageUrls() 获取<p>编辑所需要的源图片</p>
 * @method void setImageUrls(array $ImageUrls) 设置<p>编辑所需要的源图片</p>
 * @method string getPrompt() 获取<p>想编辑的内容提示词</p>
 * @method void setPrompt(string $Prompt) 设置<p>想编辑的内容提示词</p>
 * @method string getEnhance() 获取<p>表示开启提示词增强，平台先增强提示词，再开始编辑。</p><p>枚举值：</p><ul><li>true： 开启提示词增强</li><li>false： 关闭提示词增强</li></ul><p>直接使用传入的 prompt。 省略或 null 时默认为 true； 已使用增强接口返回的 prompt 时，传 false，避免重复增强</p>
 * @method void setEnhance(string $Enhance) 设置<p>表示开启提示词增强，平台先增强提示词，再开始编辑。</p><p>枚举值：</p><ul><li>true： 开启提示词增强</li><li>false： 关闭提示词增强</li></ul><p>直接使用传入的 prompt。 省略或 null 时默认为 true； 已使用增强接口返回的 prompt 时，传 false，避免重复增强</p>
 */
class CreateAvatarEditingLiveRequest extends AbstractModel
{
    /**
     * @var string <p>通道ID，这里是待编辑的直播流的源ID</p>
     */
    public $ChannelId;

    /**
     * @var string <p>各种编辑场景的参考图</p>
     */
    public $ImageUrl;

    /**
     * @var string <p>支持的编辑类型</p><p>枚举值：</p><ul><li>style_transfer： 整体风格迁移</li><li>virtual_tryon： 虚拟试穿</li><li>subject_replacement： 主体替换</li><li>background_replacement： 背景替换</li></ul><p>默认值：style_transfer</p>
     */
    public $EditingType;

    /**
     * @var string <p>转推给cdn的url地址</p>
     */
    public $PublishCdnUrl;

    /**
     * @var string <p>实时编辑模型</p><p>枚举值：</p><ul><li>V-avatar-s2： avatar-s2</li><li>V-avatar-s3： avatar-s3</li></ul><p>默认值：V-avatar-s2</p>
     */
    public $Model;

    /**
     * @var array <p>编辑所需要的源图片</p>
     */
    public $ImageUrls;

    /**
     * @var string <p>想编辑的内容提示词</p>
     */
    public $Prompt;

    /**
     * @var string <p>表示开启提示词增强，平台先增强提示词，再开始编辑。</p><p>枚举值：</p><ul><li>true： 开启提示词增强</li><li>false： 关闭提示词增强</li></ul><p>直接使用传入的 prompt。 省略或 null 时默认为 true； 已使用增强接口返回的 prompt 时，传 false，避免重复增强</p>
     */
    public $Enhance;

    /**
     * @param string $ChannelId <p>通道ID，这里是待编辑的直播流的源ID</p>
     * @param string $ImageUrl <p>各种编辑场景的参考图</p>
     * @param string $EditingType <p>支持的编辑类型</p><p>枚举值：</p><ul><li>style_transfer： 整体风格迁移</li><li>virtual_tryon： 虚拟试穿</li><li>subject_replacement： 主体替换</li><li>background_replacement： 背景替换</li></ul><p>默认值：style_transfer</p>
     * @param string $PublishCdnUrl <p>转推给cdn的url地址</p>
     * @param string $Model <p>实时编辑模型</p><p>枚举值：</p><ul><li>V-avatar-s2： avatar-s2</li><li>V-avatar-s3： avatar-s3</li></ul><p>默认值：V-avatar-s2</p>
     * @param array $ImageUrls <p>编辑所需要的源图片</p>
     * @param string $Prompt <p>想编辑的内容提示词</p>
     * @param string $Enhance <p>表示开启提示词增强，平台先增强提示词，再开始编辑。</p><p>枚举值：</p><ul><li>true： 开启提示词增强</li><li>false： 关闭提示词增强</li></ul><p>直接使用传入的 prompt。 省略或 null 时默认为 true； 已使用增强接口返回的 prompt 时，传 false，避免重复增强</p>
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

        if (array_key_exists("ImageUrl",$param) and $param["ImageUrl"] !== null) {
            $this->ImageUrl = $param["ImageUrl"];
        }

        if (array_key_exists("EditingType",$param) and $param["EditingType"] !== null) {
            $this->EditingType = $param["EditingType"];
        }

        if (array_key_exists("PublishCdnUrl",$param) and $param["PublishCdnUrl"] !== null) {
            $this->PublishCdnUrl = $param["PublishCdnUrl"];
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("ImageUrls",$param) and $param["ImageUrls"] !== null) {
            $this->ImageUrls = $param["ImageUrls"];
        }

        if (array_key_exists("Prompt",$param) and $param["Prompt"] !== null) {
            $this->Prompt = $param["Prompt"];
        }

        if (array_key_exists("Enhance",$param) and $param["Enhance"] !== null) {
            $this->Enhance = $param["Enhance"];
        }
    }
}
