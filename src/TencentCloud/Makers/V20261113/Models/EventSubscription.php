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
 * 事件订阅详情
 *
 * @method string getSubscriptionId() 获取<p>订阅 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSubscriptionId(string $SubscriptionId) 设置<p>订阅 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getZoneId() 获取<p>站点 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setZoneId(string $ZoneId) 设置<p>站点 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getProjectIds() 获取<p>订阅的项目 ID 列表；为 null 表示订阅站点下全部项目</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProjectIds(array $ProjectIds) 设置<p>订阅的项目 ID 列表；为 null 表示订阅站点下全部项目</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getEventTypes() 获取<p>订阅的事件类型列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEventTypes(array $EventTypes) 设置<p>订阅的事件类型列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getNotificationType() 获取<p>通知方式：webhook（Webhook 推送）、internal（站内信）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNotificationType(string $NotificationType) 设置<p>通知方式：webhook（Webhook 推送）、internal（站内信）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTargetUrl() 获取<p>Webhook 推送地址；非 webhook 方式为 null</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTargetUrl(string $TargetUrl) 设置<p>Webhook 推送地址；非 webhook 方式为 null</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getIsActive() 获取<p>是否启用</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsActive(boolean $IsActive) 设置<p>是否启用</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreatedAt() 获取<p>创建时间，ISO 8601 格式（UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreatedAt(string $CreatedAt) 设置<p>创建时间，ISO 8601 格式（UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUpdatedAt() 获取<p>更新时间，ISO 8601 格式（UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUpdatedAt(string $UpdatedAt) 设置<p>更新时间，ISO 8601 格式（UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class EventSubscription extends AbstractModel
{
    /**
     * @var string <p>订阅 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SubscriptionId;

    /**
     * @var string <p>站点 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ZoneId;

    /**
     * @var array <p>订阅的项目 ID 列表；为 null 表示订阅站点下全部项目</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProjectIds;

    /**
     * @var array <p>订阅的事件类型列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EventTypes;

    /**
     * @var string <p>通知方式：webhook（Webhook 推送）、internal（站内信）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NotificationType;

    /**
     * @var string <p>Webhook 推送地址；非 webhook 方式为 null</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TargetUrl;

    /**
     * @var boolean <p>是否启用</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsActive;

    /**
     * @var string <p>创建时间，ISO 8601 格式（UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreatedAt;

    /**
     * @var string <p>更新时间，ISO 8601 格式（UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UpdatedAt;

    /**
     * @param string $SubscriptionId <p>订阅 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ZoneId <p>站点 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ProjectIds <p>订阅的项目 ID 列表；为 null 表示订阅站点下全部项目</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $EventTypes <p>订阅的事件类型列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $NotificationType <p>通知方式：webhook（Webhook 推送）、internal（站内信）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TargetUrl <p>Webhook 推送地址；非 webhook 方式为 null</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $IsActive <p>是否启用</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreatedAt <p>创建时间，ISO 8601 格式（UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UpdatedAt <p>更新时间，ISO 8601 格式（UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("SubscriptionId",$param) and $param["SubscriptionId"] !== null) {
            $this->SubscriptionId = $param["SubscriptionId"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("ProjectIds",$param) and $param["ProjectIds"] !== null) {
            $this->ProjectIds = $param["ProjectIds"];
        }

        if (array_key_exists("EventTypes",$param) and $param["EventTypes"] !== null) {
            $this->EventTypes = $param["EventTypes"];
        }

        if (array_key_exists("NotificationType",$param) and $param["NotificationType"] !== null) {
            $this->NotificationType = $param["NotificationType"];
        }

        if (array_key_exists("TargetUrl",$param) and $param["TargetUrl"] !== null) {
            $this->TargetUrl = $param["TargetUrl"];
        }

        if (array_key_exists("IsActive",$param) and $param["IsActive"] !== null) {
            $this->IsActive = $param["IsActive"];
        }

        if (array_key_exists("CreatedAt",$param) and $param["CreatedAt"] !== null) {
            $this->CreatedAt = $param["CreatedAt"];
        }

        if (array_key_exists("UpdatedAt",$param) and $param["UpdatedAt"] !== null) {
            $this->UpdatedAt = $param["UpdatedAt"];
        }
    }
}
