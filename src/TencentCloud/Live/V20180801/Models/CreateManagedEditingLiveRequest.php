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
 * CreateManagedEditingLive请求参数结构体
 *
 * @method string getChannelId() 获取<p>通道ID，这里是待编辑的直播流的源ID</p>
 * @method void setChannelId(string $ChannelId) 设置<p>通道ID，这里是待编辑的直播流的源ID</p>
 * @method string getImageUrl() 获取<p>各种编辑场景的参考图</p>
 * @method void setImageUrl(string $ImageUrl) 设置<p>各种编辑场景的参考图</p>
 * @method string getEditingType() 获取<p>支持的编辑类型</p><p>枚举值：</p><ul><li>style_transfer： 整体风格迁移</li><li>virtual_tryon： 虚拟试穿</li><li>subject_replacement： 主体替换</li><li>background_replacement： 背景替换</li></ul><p>默认值：style_transfer</p>
 * @method void setEditingType(string $EditingType) 设置<p>支持的编辑类型</p><p>枚举值：</p><ul><li>style_transfer： 整体风格迁移</li><li>virtual_tryon： 虚拟试穿</li><li>subject_replacement： 主体替换</li><li>background_replacement： 背景替换</li></ul><p>默认值：style_transfer</p>
 * @method array getRtmpUrls() 获取<p>编辑后的结果转推的目的地址</p><p>可以为空，最多支持五个</p>
 * @method void setRtmpUrls(array $RtmpUrls) 设置<p>编辑后的结果转推的目的地址</p><p>可以为空，最多支持五个</p>
 * @method string getModel() 获取<p>实时编辑模型</p><p>枚举值：</p><ul><li>V-avatar-s2： avatar-s2</li><li>V-avatar-s3： avatar-s3</li></ul><p>默认值：V-avatar-s2</p>
 * @method void setModel(string $Model) 设置<p>实时编辑模型</p><p>枚举值：</p><ul><li>V-avatar-s2： avatar-s2</li><li>V-avatar-s3： avatar-s3</li></ul><p>默认值：V-avatar-s2</p>
 * @method string getPrompt() 获取<p>待编辑的内容提示词</p><p>仅V-avatar-s3支持</p>
 * @method void setPrompt(string $Prompt) 设置<p>待编辑的内容提示词</p><p>仅V-avatar-s3支持</p>
 * @method array getImages() 获取<p>编辑所需要的源图片</p><p>仅V-avatar-s3使用</p>
 * @method void setImages(array $Images) 设置<p>编辑所需要的源图片</p><p>仅V-avatar-s3使用</p>
 * @method boolean getEnhance() 获取<p>表示开启提示词增强，平台先增强提示词，再开始编辑。</p><p>枚举值：</p><ul><li>true： 开启提示词增强</li><li>false： 关闭提示词增强</li></ul><p>直接使用传入的 prompt。 省略或 null 时默认为 true； 已使用增强接口返回的 prompt 时，传 false，避免重复增强</p>
 * @method void setEnhance(boolean $Enhance) 设置<p>表示开启提示词增强，平台先增强提示词，再开始编辑。</p><p>枚举值：</p><ul><li>true： 开启提示词增强</li><li>false： 关闭提示词增强</li></ul><p>直接使用传入的 prompt。 省略或 null 时默认为 true； 已使用增强接口返回的 prompt 时，传 false，避免重复增强</p>
 * @method string getResolution() 获取<p>生成编辑视频的分辨率</p><p>枚举值：</p><ul><li>540p： 仅V-avatar-s2支持</li><li>720p： V-avatar-s2/s3均支持</li><li>1080p： V-avatar-s2/s3均支持</li></ul>
 * @method void setResolution(string $Resolution) 设置<p>生成编辑视频的分辨率</p><p>枚举值：</p><ul><li>540p： 仅V-avatar-s2支持</li><li>720p： V-avatar-s2/s3均支持</li><li>1080p： V-avatar-s2/s3均支持</li></ul>
 */
class CreateManagedEditingLiveRequest extends AbstractModel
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
     * @var array <p>编辑后的结果转推的目的地址</p><p>可以为空，最多支持五个</p>
     */
    public $RtmpUrls;

    /**
     * @var string <p>实时编辑模型</p><p>枚举值：</p><ul><li>V-avatar-s2： avatar-s2</li><li>V-avatar-s3： avatar-s3</li></ul><p>默认值：V-avatar-s2</p>
     */
    public $Model;

    /**
     * @var string <p>待编辑的内容提示词</p><p>仅V-avatar-s3支持</p>
     */
    public $Prompt;

    /**
     * @var array <p>编辑所需要的源图片</p><p>仅V-avatar-s3使用</p>
     */
    public $Images;

    /**
     * @var boolean <p>表示开启提示词增强，平台先增强提示词，再开始编辑。</p><p>枚举值：</p><ul><li>true： 开启提示词增强</li><li>false： 关闭提示词增强</li></ul><p>直接使用传入的 prompt。 省略或 null 时默认为 true； 已使用增强接口返回的 prompt 时，传 false，避免重复增强</p>
     */
    public $Enhance;

    /**
     * @var string <p>生成编辑视频的分辨率</p><p>枚举值：</p><ul><li>540p： 仅V-avatar-s2支持</li><li>720p： V-avatar-s2/s3均支持</li><li>1080p： V-avatar-s2/s3均支持</li></ul>
     */
    public $Resolution;

    /**
     * @param string $ChannelId <p>通道ID，这里是待编辑的直播流的源ID</p>
     * @param string $ImageUrl <p>各种编辑场景的参考图</p>
     * @param string $EditingType <p>支持的编辑类型</p><p>枚举值：</p><ul><li>style_transfer： 整体风格迁移</li><li>virtual_tryon： 虚拟试穿</li><li>subject_replacement： 主体替换</li><li>background_replacement： 背景替换</li></ul><p>默认值：style_transfer</p>
     * @param array $RtmpUrls <p>编辑后的结果转推的目的地址</p><p>可以为空，最多支持五个</p>
     * @param string $Model <p>实时编辑模型</p><p>枚举值：</p><ul><li>V-avatar-s2： avatar-s2</li><li>V-avatar-s3： avatar-s3</li></ul><p>默认值：V-avatar-s2</p>
     * @param string $Prompt <p>待编辑的内容提示词</p><p>仅V-avatar-s3支持</p>
     * @param array $Images <p>编辑所需要的源图片</p><p>仅V-avatar-s3使用</p>
     * @param boolean $Enhance <p>表示开启提示词增强，平台先增强提示词，再开始编辑。</p><p>枚举值：</p><ul><li>true： 开启提示词增强</li><li>false： 关闭提示词增强</li></ul><p>直接使用传入的 prompt。 省略或 null 时默认为 true； 已使用增强接口返回的 prompt 时，传 false，避免重复增强</p>
     * @param string $Resolution <p>生成编辑视频的分辨率</p><p>枚举值：</p><ul><li>540p： 仅V-avatar-s2支持</li><li>720p： V-avatar-s2/s3均支持</li><li>1080p： V-avatar-s2/s3均支持</li></ul>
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

        if (array_key_exists("RtmpUrls",$param) and $param["RtmpUrls"] !== null) {
            $this->RtmpUrls = $param["RtmpUrls"];
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("Prompt",$param) and $param["Prompt"] !== null) {
            $this->Prompt = $param["Prompt"];
        }

        if (array_key_exists("Images",$param) and $param["Images"] !== null) {
            $this->Images = $param["Images"];
        }

        if (array_key_exists("Enhance",$param) and $param["Enhance"] !== null) {
            $this->Enhance = $param["Enhance"];
        }

        if (array_key_exists("Resolution",$param) and $param["Resolution"] !== null) {
            $this->Resolution = $param["Resolution"];
        }
    }
}
