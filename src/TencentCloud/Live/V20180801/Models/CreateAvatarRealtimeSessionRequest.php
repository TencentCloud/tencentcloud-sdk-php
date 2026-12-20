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
 * CreateAvatarRealtimeSession请求参数结构体
 *
 * @method string getChannelId() 获取<p>通道ID，这里是待编辑的直播流的源ID</p>
 * @method void setChannelId(string $ChannelId) 设置<p>通道ID，这里是待编辑的直播流的源ID</p>
 * @method string getImageUrl() 获取<p>各种编辑场景的参考图</p>
 * @method void setImageUrl(string $ImageUrl) 设置<p>各种编辑场景的参考图</p>
 * @method string getModel() 获取<p>实时会话模型</p><p>枚举值：</p><ul><li>V-avatar-s2： avatar-s2</li><li>V-avatar-s3： avatar-s3</li></ul><p>默认值：V-avatar-s2</p>
 * @method void setModel(string $Model) 设置<p>实时会话模型</p><p>枚举值：</p><ul><li>V-avatar-s2： avatar-s2</li><li>V-avatar-s3： avatar-s3</li></ul><p>默认值：V-avatar-s2</p>
 * @method boolean getActionEnabled() 获取<p>创建的实时会话，是否支持动作设置</p><p>枚举值：</p><ul><li>true： 支持</li><li>false： 不支持</li></ul><p>默认值：true</p><p>只V-avatar-s2支持</p>
 * @method void setActionEnabled(boolean $ActionEnabled) 设置<p>创建的实时会话，是否支持动作设置</p><p>枚举值：</p><ul><li>true： 支持</li><li>false： 不支持</li></ul><p>默认值：true</p><p>只V-avatar-s2支持</p>
 * @method string getActionLibraryId() 获取<p>动作库ID，其中0个系统自带动作库</p><p>默认值：0</p><p>只V-avatar-s2模型支持</p>
 * @method void setActionLibraryId(string $ActionLibraryId) 设置<p>动作库ID，其中0个系统自带动作库</p><p>默认值：0</p><p>只V-avatar-s2模型支持</p>
 * @method string getModeration() 获取<p>内容安全审核</p><p>枚举值：</p><ul><li>disabled： 不审核</li><li>strict： 开启审核</li></ul><p>默认值：disabled</p><p>只V-avatar-s2模型支持</p>
 * @method void setModeration(string $Moderation) 设置<p>内容安全审核</p><p>枚举值：</p><ul><li>disabled： 不审核</li><li>strict： 开启审核</li></ul><p>默认值：disabled</p><p>只V-avatar-s2模型支持</p>
 * @method string getIdleMotionEnabled() 获取<p>待机动作</p><p>枚举值：</p><ul><li>true： 开启</li><li>false： 关闭</li></ul>
 * @method void setIdleMotionEnabled(string $IdleMotionEnabled) 设置<p>待机动作</p><p>枚举值：</p><ul><li>true： 开启</li><li>false： 关闭</li></ul>
 * @method string getPublishCdnUrl() 获取<p>转推目标地址：把数字人画面推到客户自己直播账号的推流地址，只支持 rtmp</p>
 * @method void setPublishCdnUrl(string $PublishCdnUrl) 设置<p>转推目标地址：把数字人画面推到客户自己直播账号的推流地址，只支持 rtmp</p>
 * @method string getPersona() 获取<p>实时会话数字人人设</p><p>只有V-avatar-s3模型支持</p>
 * @method void setPersona(string $Persona) 设置<p>实时会话数字人人设</p><p>只有V-avatar-s3模型支持</p>
 */
class CreateAvatarRealtimeSessionRequest extends AbstractModel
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
     * @var string <p>实时会话模型</p><p>枚举值：</p><ul><li>V-avatar-s2： avatar-s2</li><li>V-avatar-s3： avatar-s3</li></ul><p>默认值：V-avatar-s2</p>
     */
    public $Model;

    /**
     * @var boolean <p>创建的实时会话，是否支持动作设置</p><p>枚举值：</p><ul><li>true： 支持</li><li>false： 不支持</li></ul><p>默认值：true</p><p>只V-avatar-s2支持</p>
     */
    public $ActionEnabled;

    /**
     * @var string <p>动作库ID，其中0个系统自带动作库</p><p>默认值：0</p><p>只V-avatar-s2模型支持</p>
     */
    public $ActionLibraryId;

    /**
     * @var string <p>内容安全审核</p><p>枚举值：</p><ul><li>disabled： 不审核</li><li>strict： 开启审核</li></ul><p>默认值：disabled</p><p>只V-avatar-s2模型支持</p>
     */
    public $Moderation;

    /**
     * @var string <p>待机动作</p><p>枚举值：</p><ul><li>true： 开启</li><li>false： 关闭</li></ul>
     */
    public $IdleMotionEnabled;

    /**
     * @var string <p>转推目标地址：把数字人画面推到客户自己直播账号的推流地址，只支持 rtmp</p>
     */
    public $PublishCdnUrl;

    /**
     * @var string <p>实时会话数字人人设</p><p>只有V-avatar-s3模型支持</p>
     */
    public $Persona;

    /**
     * @param string $ChannelId <p>通道ID，这里是待编辑的直播流的源ID</p>
     * @param string $ImageUrl <p>各种编辑场景的参考图</p>
     * @param string $Model <p>实时会话模型</p><p>枚举值：</p><ul><li>V-avatar-s2： avatar-s2</li><li>V-avatar-s3： avatar-s3</li></ul><p>默认值：V-avatar-s2</p>
     * @param boolean $ActionEnabled <p>创建的实时会话，是否支持动作设置</p><p>枚举值：</p><ul><li>true： 支持</li><li>false： 不支持</li></ul><p>默认值：true</p><p>只V-avatar-s2支持</p>
     * @param string $ActionLibraryId <p>动作库ID，其中0个系统自带动作库</p><p>默认值：0</p><p>只V-avatar-s2模型支持</p>
     * @param string $Moderation <p>内容安全审核</p><p>枚举值：</p><ul><li>disabled： 不审核</li><li>strict： 开启审核</li></ul><p>默认值：disabled</p><p>只V-avatar-s2模型支持</p>
     * @param string $IdleMotionEnabled <p>待机动作</p><p>枚举值：</p><ul><li>true： 开启</li><li>false： 关闭</li></ul>
     * @param string $PublishCdnUrl <p>转推目标地址：把数字人画面推到客户自己直播账号的推流地址，只支持 rtmp</p>
     * @param string $Persona <p>实时会话数字人人设</p><p>只有V-avatar-s3模型支持</p>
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

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("ActionEnabled",$param) and $param["ActionEnabled"] !== null) {
            $this->ActionEnabled = $param["ActionEnabled"];
        }

        if (array_key_exists("ActionLibraryId",$param) and $param["ActionLibraryId"] !== null) {
            $this->ActionLibraryId = $param["ActionLibraryId"];
        }

        if (array_key_exists("Moderation",$param) and $param["Moderation"] !== null) {
            $this->Moderation = $param["Moderation"];
        }

        if (array_key_exists("IdleMotionEnabled",$param) and $param["IdleMotionEnabled"] !== null) {
            $this->IdleMotionEnabled = $param["IdleMotionEnabled"];
        }

        if (array_key_exists("PublishCdnUrl",$param) and $param["PublishCdnUrl"] !== null) {
            $this->PublishCdnUrl = $param["PublishCdnUrl"];
        }

        if (array_key_exists("Persona",$param) and $param["Persona"] !== null) {
            $this->Persona = $param["Persona"];
        }
    }
}
