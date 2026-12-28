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
namespace TencentCloud\Bdrc\V20260330\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeBackupGroupRollbackTasks请求参数结构体
 *
 * @method array getFilters() 获取<p>过滤条件。</p><ul><li>task-id - Array of String - 是否必填：否 - 按恢复任务ID过滤。</li><li>backup-group-id - Array of String - 是否必填：否 - 按备份组ID过滤。</li><li>source-instance-id - Array of String - 是否必填：否 - 按源实例ID过滤，如 ins-xxx。</li><li>target-instance-id - Array of String - 是否必填：否 - 按目标实例ID过滤，如 ins-xxx。</li><li>instance-id - Array of String - 是否必填：否 - 按实例ID过滤，同时匹配源实例和目标实例。</li><li>status - Array of String - 是否必填：否 - 按恢复任务状态过滤，取值：init（初始化）、migrating（恢复中）、done（已完成）、failed（失败）、partialSuccess（部分成功）。</li><li>rollback-type - Array of String - 是否必填：否 - 按恢复类型过滤，取值：ORIGINAL（原实例恢复）、NEW（新建实例恢复）。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded。</p>
 * @method void setFilters(array $Filters) 设置<p>过滤条件。</p><ul><li>task-id - Array of String - 是否必填：否 - 按恢复任务ID过滤。</li><li>backup-group-id - Array of String - 是否必填：否 - 按备份组ID过滤。</li><li>source-instance-id - Array of String - 是否必填：否 - 按源实例ID过滤，如 ins-xxx。</li><li>target-instance-id - Array of String - 是否必填：否 - 按目标实例ID过滤，如 ins-xxx。</li><li>instance-id - Array of String - 是否必填：否 - 按实例ID过滤，同时匹配源实例和目标实例。</li><li>status - Array of String - 是否必填：否 - 按恢复任务状态过滤，取值：init（初始化）、migrating（恢复中）、done（已完成）、failed（失败）、partialSuccess（部分成功）。</li><li>rollback-type - Array of String - 是否必填：否 - 按恢复类型过滤，取值：ORIGINAL（原实例恢复）、NEW（新建实例恢复）。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded。</p>
 * @method integer getOffset() 获取<p>偏移量，默认0</p>
 * @method void setOffset(integer $Offset) 设置<p>偏移量，默认0</p>
 * @method integer getLimit() 获取<p>返回数量，默认20，最大100</p>
 * @method void setLimit(integer $Limit) 设置<p>返回数量，默认20，最大100</p>
 * @method string getOrder() 获取<p>排序方式</p><p>枚举值：</p><ul><li>ASC： 升序排序</li><li>DESC： 降序排序</li></ul><p>默认值：DESC</p>
 * @method void setOrder(string $Order) 设置<p>排序方式</p><p>枚举值：</p><ul><li>ASC： 升序排序</li><li>DESC： 降序排序</li></ul><p>默认值：DESC</p>
 * @method string getOrderField() 获取<p>排序字段</p><p>枚举值：</p><ul><li>CREATE_TIME： 创建时间</li></ul><p>默认值：CREATE_TIME</p>
 * @method void setOrderField(string $OrderField) 设置<p>排序字段</p><p>枚举值：</p><ul><li>CREATE_TIME： 创建时间</li></ul><p>默认值：CREATE_TIME</p>
 */
class DescribeBackupGroupRollbackTasksRequest extends AbstractModel
{
    /**
     * @var array <p>过滤条件。</p><ul><li>task-id - Array of String - 是否必填：否 - 按恢复任务ID过滤。</li><li>backup-group-id - Array of String - 是否必填：否 - 按备份组ID过滤。</li><li>source-instance-id - Array of String - 是否必填：否 - 按源实例ID过滤，如 ins-xxx。</li><li>target-instance-id - Array of String - 是否必填：否 - 按目标实例ID过滤，如 ins-xxx。</li><li>instance-id - Array of String - 是否必填：否 - 按实例ID过滤，同时匹配源实例和目标实例。</li><li>status - Array of String - 是否必填：否 - 按恢复任务状态过滤，取值：init（初始化）、migrating（恢复中）、done（已完成）、failed（失败）、partialSuccess（部分成功）。</li><li>rollback-type - Array of String - 是否必填：否 - 按恢复类型过滤，取值：ORIGINAL（原实例恢复）、NEW（新建实例恢复）。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded。</p>
     */
    public $Filters;

    /**
     * @var integer <p>偏移量，默认0</p>
     */
    public $Offset;

    /**
     * @var integer <p>返回数量，默认20，最大100</p>
     */
    public $Limit;

    /**
     * @var string <p>排序方式</p><p>枚举值：</p><ul><li>ASC： 升序排序</li><li>DESC： 降序排序</li></ul><p>默认值：DESC</p>
     */
    public $Order;

    /**
     * @var string <p>排序字段</p><p>枚举值：</p><ul><li>CREATE_TIME： 创建时间</li></ul><p>默认值：CREATE_TIME</p>
     */
    public $OrderField;

    /**
     * @param array $Filters <p>过滤条件。</p><ul><li>task-id - Array of String - 是否必填：否 - 按恢复任务ID过滤。</li><li>backup-group-id - Array of String - 是否必填：否 - 按备份组ID过滤。</li><li>source-instance-id - Array of String - 是否必填：否 - 按源实例ID过滤，如 ins-xxx。</li><li>target-instance-id - Array of String - 是否必填：否 - 按目标实例ID过滤，如 ins-xxx。</li><li>instance-id - Array of String - 是否必填：否 - 按实例ID过滤，同时匹配源实例和目标实例。</li><li>status - Array of String - 是否必填：否 - 按恢复任务状态过滤，取值：init（初始化）、migrating（恢复中）、done（已完成）、failed（失败）、partialSuccess（部分成功）。</li><li>rollback-type - Array of String - 是否必填：否 - 按恢复类型过滤，取值：ORIGINAL（原实例恢复）、NEW（新建实例恢复）。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded。</p>
     * @param integer $Offset <p>偏移量，默认0</p>
     * @param integer $Limit <p>返回数量，默认20，最大100</p>
     * @param string $Order <p>排序方式</p><p>枚举值：</p><ul><li>ASC： 升序排序</li><li>DESC： 降序排序</li></ul><p>默认值：DESC</p>
     * @param string $OrderField <p>排序字段</p><p>枚举值：</p><ul><li>CREATE_TIME： 创建时间</li></ul><p>默认值：CREATE_TIME</p>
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
        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new FilterModel();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Order",$param) and $param["Order"] !== null) {
            $this->Order = $param["Order"];
        }

        if (array_key_exists("OrderField",$param) and $param["OrderField"] !== null) {
            $this->OrderField = $param["OrderField"];
        }
    }
}
