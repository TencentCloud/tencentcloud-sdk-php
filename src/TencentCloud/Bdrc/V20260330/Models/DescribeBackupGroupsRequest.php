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
 * DescribeBackupGroups请求参数结构体
 *
 * @method array getFilters() 获取<p>过滤条件。</p><ul><li>backup-group-id - Array of String - 是否必填：否 - 按备份组ID过滤。</li><li>backup-group-name - Array of String - 是否必填：否 - 按备份组名称过滤，支持模糊匹配，多个取值之间为“或”关系。</li><li>backup-group-state - Array of String - 是否必填：否 - 按备份组状态过滤，取值：NORMAL（正常）、CREATING（创建中）、ROLLBACKING（回滚中）、TORECYCLE（待回收）。</li><li>backup-id - Array of String - 是否必填：否 - 按备份组内的备份ID过滤。</li><li>instance-id - Array of String - 是否必填：否 - 按备份组所属实例ID过滤，如 ins-xxx。</li><li>auto-backup-policy-id - Array of String - 是否必填：否 - 按创建备份组的定期备份策略ID过滤。</li><li>create-time-range - Array of String - 是否必填：否 - 按创建时间范围过滤，需传入 2 个取值（起始时间、结束时间），格式为 YYYY-MM-DD HH:MM:SS。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded；其中 create-time-range 另有特定的取值数量要求，以该过滤条件的说明为准。</p>
 * @method void setFilters(array $Filters) 设置<p>过滤条件。</p><ul><li>backup-group-id - Array of String - 是否必填：否 - 按备份组ID过滤。</li><li>backup-group-name - Array of String - 是否必填：否 - 按备份组名称过滤，支持模糊匹配，多个取值之间为“或”关系。</li><li>backup-group-state - Array of String - 是否必填：否 - 按备份组状态过滤，取值：NORMAL（正常）、CREATING（创建中）、ROLLBACKING（回滚中）、TORECYCLE（待回收）。</li><li>backup-id - Array of String - 是否必填：否 - 按备份组内的备份ID过滤。</li><li>instance-id - Array of String - 是否必填：否 - 按备份组所属实例ID过滤，如 ins-xxx。</li><li>auto-backup-policy-id - Array of String - 是否必填：否 - 按创建备份组的定期备份策略ID过滤。</li><li>create-time-range - Array of String - 是否必填：否 - 按创建时间范围过滤，需传入 2 个取值（起始时间、结束时间），格式为 YYYY-MM-DD HH:MM:SS。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded；其中 create-time-range 另有特定的取值数量要求，以该过滤条件的说明为准。</p>
 * @method integer getOffset() 获取偏移量，默认0
 * @method void setOffset(integer $Offset) 设置偏移量，默认0
 * @method integer getLimit() 获取返回数量，默认20，最大500
 * @method void setLimit(integer $Limit) 设置返回数量，默认20，最大500
 * @method string getOrder() 获取<p>排序方式</p><p>枚举值：</p><ul><li>ASC： 升序排序</li><li>DESC： 降序排序</li></ul><p>默认值：DESC</p>
 * @method void setOrder(string $Order) 设置<p>排序方式</p><p>枚举值：</p><ul><li>ASC： 升序排序</li><li>DESC： 降序排序</li></ul><p>默认值：DESC</p>
 * @method string getOrderField() 获取<p>排序字段</p><p>枚举值：</p><ul><li>CREATE_TIME： 创建时间</li></ul><p>默认值：CREATE_TIME</p>
 * @method void setOrderField(string $OrderField) 设置<p>排序字段</p><p>枚举值：</p><ul><li>CREATE_TIME： 创建时间</li></ul><p>默认值：CREATE_TIME</p>
 */
class DescribeBackupGroupsRequest extends AbstractModel
{
    /**
     * @var array <p>过滤条件。</p><ul><li>backup-group-id - Array of String - 是否必填：否 - 按备份组ID过滤。</li><li>backup-group-name - Array of String - 是否必填：否 - 按备份组名称过滤，支持模糊匹配，多个取值之间为“或”关系。</li><li>backup-group-state - Array of String - 是否必填：否 - 按备份组状态过滤，取值：NORMAL（正常）、CREATING（创建中）、ROLLBACKING（回滚中）、TORECYCLE（待回收）。</li><li>backup-id - Array of String - 是否必填：否 - 按备份组内的备份ID过滤。</li><li>instance-id - Array of String - 是否必填：否 - 按备份组所属实例ID过滤，如 ins-xxx。</li><li>auto-backup-policy-id - Array of String - 是否必填：否 - 按创建备份组的定期备份策略ID过滤。</li><li>create-time-range - Array of String - 是否必填：否 - 按创建时间范围过滤，需传入 2 个取值（起始时间、结束时间），格式为 YYYY-MM-DD HH:MM:SS。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded；其中 create-time-range 另有特定的取值数量要求，以该过滤条件的说明为准。</p>
     */
    public $Filters;

    /**
     * @var integer 偏移量，默认0
     */
    public $Offset;

    /**
     * @var integer 返回数量，默认20，最大500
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
     * @param array $Filters <p>过滤条件。</p><ul><li>backup-group-id - Array of String - 是否必填：否 - 按备份组ID过滤。</li><li>backup-group-name - Array of String - 是否必填：否 - 按备份组名称过滤，支持模糊匹配，多个取值之间为“或”关系。</li><li>backup-group-state - Array of String - 是否必填：否 - 按备份组状态过滤，取值：NORMAL（正常）、CREATING（创建中）、ROLLBACKING（回滚中）、TORECYCLE（待回收）。</li><li>backup-id - Array of String - 是否必填：否 - 按备份组内的备份ID过滤。</li><li>instance-id - Array of String - 是否必填：否 - 按备份组所属实例ID过滤，如 ins-xxx。</li><li>auto-backup-policy-id - Array of String - 是否必填：否 - 按创建备份组的定期备份策略ID过滤。</li><li>create-time-range - Array of String - 是否必填：否 - 按创建时间范围过滤，需传入 2 个取值（起始时间、结束时间），格式为 YYYY-MM-DD HH:MM:SS。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded；其中 create-time-range 另有特定的取值数量要求，以该过滤条件的说明为准。</p>
     * @param integer $Offset 偏移量，默认0
     * @param integer $Limit 返回数量，默认20，最大500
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
