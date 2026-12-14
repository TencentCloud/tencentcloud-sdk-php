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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateEventSubscriptions请求参数结构体
 *
 * @method string getZoneId() 获取<p>Makers 站点 ID</p>
 * @method void setZoneId(string $ZoneId) 设置<p>Makers 站点 ID</p>
 * @method array getEventTypes() 获取<p>订阅的事件类型列表，至少 1 个。取值：deployment.created（部署创建）、deployment.building（部署构建中）、deployment.succeeded（部署成功）、deployment.failed（部署失败）、deployment.promoted（部署发布）、project.created（项目创建）、project.deleted（项目删除）、project.updated（项目更新）、domain.added（域名添加）、domain.verified（域名验证通过）、domain.ssl.issued（域名证书签发）</p>
 * @method void setEventTypes(array $EventTypes) 设置<p>订阅的事件类型列表，至少 1 个。取值：deployment.created（部署创建）、deployment.building（部署构建中）、deployment.succeeded（部署成功）、deployment.failed（部署失败）、deployment.promoted（部署发布）、project.created（项目创建）、project.deleted（项目删除）、project.updated（项目更新）、domain.added（域名添加）、domain.verified（域名验证通过）、domain.ssl.issued（域名证书签发）</p>
 * @method string getNotificationType() 获取<p>通知方式。取值：webhook（Webhook 推送）、internal（站内信）</p>
 * @method void setNotificationType(string $NotificationType) 设置<p>通知方式。取值：webhook（Webhook 推送）、internal（站内信）</p>
 * @method array getProjectIds() 获取<p>订阅的项目 ID 列表，单个 ID 长度 6~64。不传表示订阅站点下全部项目（含后续新建项目）</p>
 * @method void setProjectIds(array $ProjectIds) 设置<p>订阅的项目 ID 列表，单个 ID 长度 6~64。不传表示订阅站点下全部项目（含后续新建项目）</p>
 * @method string getTargetUrl() 获取<p>Webhook 推送地址，必须以 http:// 或 https:// 开头，最长 500 个字符。NotificationType 为 webhook 时必填</p>
 * @method void setTargetUrl(string $TargetUrl) 设置<p>Webhook 推送地址，必须以 http:// 或 https:// 开头，最长 500 个字符。NotificationType 为 webhook 时必填</p>
 * @method string getWebhookToken() 获取<p>Webhook 鉴权 Token，长度 8~128，推送时携带供接收方校验来源。不传时自动生成并在出参中返回</p>
 * @method void setWebhookToken(string $WebhookToken) 设置<p>Webhook 鉴权 Token，长度 8~128，推送时携带供接收方校验来源。不传时自动生成并在出参中返回</p>
 * @method boolean getIsActive() 获取<p>是否启用订阅，默认 true</p>
 * @method void setIsActive(boolean $IsActive) 设置<p>是否启用订阅，默认 true</p>
 */
class CreateEventSubscriptionsRequest extends AbstractModel
{
    /**
     * @var string <p>Makers 站点 ID</p>
     */
    public $ZoneId;

    /**
     * @var array <p>订阅的事件类型列表，至少 1 个。取值：deployment.created（部署创建）、deployment.building（部署构建中）、deployment.succeeded（部署成功）、deployment.failed（部署失败）、deployment.promoted（部署发布）、project.created（项目创建）、project.deleted（项目删除）、project.updated（项目更新）、domain.added（域名添加）、domain.verified（域名验证通过）、domain.ssl.issued（域名证书签发）</p>
     */
    public $EventTypes;

    /**
     * @var string <p>通知方式。取值：webhook（Webhook 推送）、internal（站内信）</p>
     */
    public $NotificationType;

    /**
     * @var array <p>订阅的项目 ID 列表，单个 ID 长度 6~64。不传表示订阅站点下全部项目（含后续新建项目）</p>
     */
    public $ProjectIds;

    /**
     * @var string <p>Webhook 推送地址，必须以 http:// 或 https:// 开头，最长 500 个字符。NotificationType 为 webhook 时必填</p>
     */
    public $TargetUrl;

    /**
     * @var string <p>Webhook 鉴权 Token，长度 8~128，推送时携带供接收方校验来源。不传时自动生成并在出参中返回</p>
     */
    public $WebhookToken;

    /**
     * @var boolean <p>是否启用订阅，默认 true</p>
     */
    public $IsActive;

    /**
     * @param string $ZoneId <p>Makers 站点 ID</p>
     * @param array $EventTypes <p>订阅的事件类型列表，至少 1 个。取值：deployment.created（部署创建）、deployment.building（部署构建中）、deployment.succeeded（部署成功）、deployment.failed（部署失败）、deployment.promoted（部署发布）、project.created（项目创建）、project.deleted（项目删除）、project.updated（项目更新）、domain.added（域名添加）、domain.verified（域名验证通过）、domain.ssl.issued（域名证书签发）</p>
     * @param string $NotificationType <p>通知方式。取值：webhook（Webhook 推送）、internal（站内信）</p>
     * @param array $ProjectIds <p>订阅的项目 ID 列表，单个 ID 长度 6~64。不传表示订阅站点下全部项目（含后续新建项目）</p>
     * @param string $TargetUrl <p>Webhook 推送地址，必须以 http:// 或 https:// 开头，最长 500 个字符。NotificationType 为 webhook 时必填</p>
     * @param string $WebhookToken <p>Webhook 鉴权 Token，长度 8~128，推送时携带供接收方校验来源。不传时自动生成并在出参中返回</p>
     * @param boolean $IsActive <p>是否启用订阅，默认 true</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("EventTypes",$param) and $param["EventTypes"] !== null) {
            $this->EventTypes = $param["EventTypes"];
        }

        if (array_key_exists("NotificationType",$param) and $param["NotificationType"] !== null) {
            $this->NotificationType = $param["NotificationType"];
        }

        if (array_key_exists("ProjectIds",$param) and $param["ProjectIds"] !== null) {
            $this->ProjectIds = $param["ProjectIds"];
        }

        if (array_key_exists("TargetUrl",$param) and $param["TargetUrl"] !== null) {
            $this->TargetUrl = $param["TargetUrl"];
        }

        if (array_key_exists("WebhookToken",$param) and $param["WebhookToken"] !== null) {
            $this->WebhookToken = $param["WebhookToken"];
        }

        if (array_key_exists("IsActive",$param) and $param["IsActive"] !== null) {
            $this->IsActive = $param["IsActive"];
        }
    }
}
