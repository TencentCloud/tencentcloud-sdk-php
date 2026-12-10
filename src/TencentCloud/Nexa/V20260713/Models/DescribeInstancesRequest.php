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
namespace TencentCloud\Nexa\V20260713\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeInstances请求参数结构体
 *
 * @method string getInstanceId() 获取<p>实例ID筛选，按包含关系模糊匹配，可只传实例ID的一部分，如传 tdsqlnexa 可匹配全部实例；不传时不做该条件过滤</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID筛选，按包含关系模糊匹配，可只传实例ID的一部分，如传 tdsqlnexa 可匹配全部实例；不传时不做该条件过滤</p>
 * @method string getInstanceName() 获取<p>实例名称筛选，按包含关系模糊匹配，不区分大小写；不传时不做该条件过滤</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>实例名称筛选，按包含关系模糊匹配，不区分大小写；不传时不做该条件过滤</p>
 * @method string getStatus() 获取<p>状态筛选，精确匹配。取值：creating-创建中、running-运行中、modifying-变配中、adding_engines-添加引擎中、removing_engines-移除引擎中、modifying_dashboard-变更Dashboard中、isolating-隔离中、isolated-已隔离、destroying-销毁中、destroyed-已销毁。传入枚举外的值返回 InvalidParameterValue.Status。不传时默认排除已销毁（destroyed）的实例</p>
 * @method void setStatus(string $Status) 设置<p>状态筛选，精确匹配。取值：creating-创建中、running-运行中、modifying-变配中、adding_engines-添加引擎中、removing_engines-移除引擎中、modifying_dashboard-变更Dashboard中、isolating-隔离中、isolated-已隔离、destroying-销毁中、destroyed-已销毁。传入枚举外的值返回 InvalidParameterValue.Status。不传时默认排除已销毁（destroyed）的实例</p>
 * @method string getOrderBy() 获取<p>排序字段，区分大小写，默认值：id。取值：id-实例主键、create_time-创建时间、update_time-更新时间、instance_name-实例名称、instance_id-实例ID、status-实例状态。传入白名单外的值返回 InvalidParameterValue.OrderBy。按非唯一字段排序时会自动追加 id 作为次级排序键，保证分页结果稳定</p>
 * @method void setOrderBy(string $OrderBy) 设置<p>排序字段，区分大小写，默认值：id。取值：id-实例主键、create_time-创建时间、update_time-更新时间、instance_name-实例名称、instance_id-实例ID、status-实例状态。传入白名单外的值返回 InvalidParameterValue.OrderBy。按非唯一字段排序时会自动追加 id 作为次级排序键，保证分页结果稳定</p>
 * @method string getOrderType() 获取<p>排序方向，默认值：DESC。取值：ASC-正序、DESC-倒序。传入其他值返回 InvalidParameterValue</p>
 * @method void setOrderType(string $OrderType) 设置<p>排序方向，默认值：DESC。取值：ASC-正序、DESC-倒序。传入其他值返回 InvalidParameterValue</p>
 * @method integer getOffset() 获取<p>分页偏移量，从 0 开始，表示跳过前 N 条记录，需与 Limit 配合使用。默认值：0</p>
 * @method void setOffset(integer $Offset) 设置<p>分页偏移量，从 0 开始，表示跳过前 N 条记录，需与 Limit 配合使用。默认值：0</p>
 * @method integer getLimit() 获取<p>单次返回的记录数。取值范围：1-100，默认值：10，超出范围返回 InvalidParameterValue</p>
 * @method void setLimit(integer $Limit) 设置<p>单次返回的记录数。取值范围：1-100，默认值：10，超出范围返回 InvalidParameterValue</p>
 */
class DescribeInstancesRequest extends AbstractModel
{
    /**
     * @var string <p>实例ID筛选，按包含关系模糊匹配，可只传实例ID的一部分，如传 tdsqlnexa 可匹配全部实例；不传时不做该条件过滤</p>
     */
    public $InstanceId;

    /**
     * @var string <p>实例名称筛选，按包含关系模糊匹配，不区分大小写；不传时不做该条件过滤</p>
     */
    public $InstanceName;

    /**
     * @var string <p>状态筛选，精确匹配。取值：creating-创建中、running-运行中、modifying-变配中、adding_engines-添加引擎中、removing_engines-移除引擎中、modifying_dashboard-变更Dashboard中、isolating-隔离中、isolated-已隔离、destroying-销毁中、destroyed-已销毁。传入枚举外的值返回 InvalidParameterValue.Status。不传时默认排除已销毁（destroyed）的实例</p>
     */
    public $Status;

    /**
     * @var string <p>排序字段，区分大小写，默认值：id。取值：id-实例主键、create_time-创建时间、update_time-更新时间、instance_name-实例名称、instance_id-实例ID、status-实例状态。传入白名单外的值返回 InvalidParameterValue.OrderBy。按非唯一字段排序时会自动追加 id 作为次级排序键，保证分页结果稳定</p>
     */
    public $OrderBy;

    /**
     * @var string <p>排序方向，默认值：DESC。取值：ASC-正序、DESC-倒序。传入其他值返回 InvalidParameterValue</p>
     */
    public $OrderType;

    /**
     * @var integer <p>分页偏移量，从 0 开始，表示跳过前 N 条记录，需与 Limit 配合使用。默认值：0</p>
     */
    public $Offset;

    /**
     * @var integer <p>单次返回的记录数。取值范围：1-100，默认值：10，超出范围返回 InvalidParameterValue</p>
     */
    public $Limit;

    /**
     * @param string $InstanceId <p>实例ID筛选，按包含关系模糊匹配，可只传实例ID的一部分，如传 tdsqlnexa 可匹配全部实例；不传时不做该条件过滤</p>
     * @param string $InstanceName <p>实例名称筛选，按包含关系模糊匹配，不区分大小写；不传时不做该条件过滤</p>
     * @param string $Status <p>状态筛选，精确匹配。取值：creating-创建中、running-运行中、modifying-变配中、adding_engines-添加引擎中、removing_engines-移除引擎中、modifying_dashboard-变更Dashboard中、isolating-隔离中、isolated-已隔离、destroying-销毁中、destroyed-已销毁。传入枚举外的值返回 InvalidParameterValue.Status。不传时默认排除已销毁（destroyed）的实例</p>
     * @param string $OrderBy <p>排序字段，区分大小写，默认值：id。取值：id-实例主键、create_time-创建时间、update_time-更新时间、instance_name-实例名称、instance_id-实例ID、status-实例状态。传入白名单外的值返回 InvalidParameterValue.OrderBy。按非唯一字段排序时会自动追加 id 作为次级排序键，保证分页结果稳定</p>
     * @param string $OrderType <p>排序方向，默认值：DESC。取值：ASC-正序、DESC-倒序。传入其他值返回 InvalidParameterValue</p>
     * @param integer $Offset <p>分页偏移量，从 0 开始，表示跳过前 N 条记录，需与 Limit 配合使用。默认值：0</p>
     * @param integer $Limit <p>单次返回的记录数。取值范围：1-100，默认值：10，超出范围返回 InvalidParameterValue</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("OrderBy",$param) and $param["OrderBy"] !== null) {
            $this->OrderBy = $param["OrderBy"];
        }

        if (array_key_exists("OrderType",$param) and $param["OrderType"] !== null) {
            $this->OrderType = $param["OrderType"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
