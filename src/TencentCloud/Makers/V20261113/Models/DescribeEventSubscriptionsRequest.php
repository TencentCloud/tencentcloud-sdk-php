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
 * DescribeEventSubscriptions请求参数结构体
 *
 * @method string getZoneId() 获取<p>Makers 站点 ID</p>
 * @method void setZoneId(string $ZoneId) 设置<p>Makers 站点 ID</p>
 * @method integer getPageNumber() 获取<p>页码，从 1 开始</p>
 * @method void setPageNumber(integer $PageNumber) 设置<p>页码，从 1 开始</p>
 * @method integer getPageSize() 获取<p>每页条数，取值 1~100</p>
 * @method void setPageSize(integer $PageSize) 设置<p>每页条数，取值 1~100</p>
 * @method string getProjectId() 获取<p>按项目 ID 筛选，返回订阅了该项目或订阅了全部项目的记录</p>
 * @method void setProjectId(string $ProjectId) 设置<p>按项目 ID 筛选，返回订阅了该项目或订阅了全部项目的记录</p>
 * @method string getEventType() 获取<p>按事件类型筛选，返回包含该事件类型的订阅。取值同 CreateEventSubscriptions 的 EventTypes</p>
 * @method void setEventType(string $EventType) 设置<p>按事件类型筛选，返回包含该事件类型的订阅。取值同 CreateEventSubscriptions 的 EventTypes</p>
 * @method string getNotificationType() 获取<p>按通知方式筛选。取值：webhook（Webhook 推送）、internal（站内信）</p>
 * @method void setNotificationType(string $NotificationType) 设置<p>按通知方式筛选。取值：webhook（Webhook 推送）、internal（站内信）</p>
 * @method boolean getIsActive() 获取<p>按启用状态筛选</p>
 * @method void setIsActive(boolean $IsActive) 设置<p>按启用状态筛选</p>
 */
class DescribeEventSubscriptionsRequest extends AbstractModel
{
    /**
     * @var string <p>Makers 站点 ID</p>
     */
    public $ZoneId;

    /**
     * @var integer <p>页码，从 1 开始</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>每页条数，取值 1~100</p>
     */
    public $PageSize;

    /**
     * @var string <p>按项目 ID 筛选，返回订阅了该项目或订阅了全部项目的记录</p>
     */
    public $ProjectId;

    /**
     * @var string <p>按事件类型筛选，返回包含该事件类型的订阅。取值同 CreateEventSubscriptions 的 EventTypes</p>
     */
    public $EventType;

    /**
     * @var string <p>按通知方式筛选。取值：webhook（Webhook 推送）、internal（站内信）</p>
     */
    public $NotificationType;

    /**
     * @var boolean <p>按启用状态筛选</p>
     */
    public $IsActive;

    /**
     * @param string $ZoneId <p>Makers 站点 ID</p>
     * @param integer $PageNumber <p>页码，从 1 开始</p>
     * @param integer $PageSize <p>每页条数，取值 1~100</p>
     * @param string $ProjectId <p>按项目 ID 筛选，返回订阅了该项目或订阅了全部项目的记录</p>
     * @param string $EventType <p>按事件类型筛选，返回包含该事件类型的订阅。取值同 CreateEventSubscriptions 的 EventTypes</p>
     * @param string $NotificationType <p>按通知方式筛选。取值：webhook（Webhook 推送）、internal（站内信）</p>
     * @param boolean $IsActive <p>按启用状态筛选</p>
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

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("EventType",$param) and $param["EventType"] !== null) {
            $this->EventType = $param["EventType"];
        }

        if (array_key_exists("NotificationType",$param) and $param["NotificationType"] !== null) {
            $this->NotificationType = $param["NotificationType"];
        }

        if (array_key_exists("IsActive",$param) and $param["IsActive"] !== null) {
            $this->IsActive = $param["IsActive"];
        }
    }
}
