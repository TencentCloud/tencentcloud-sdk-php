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
 * DescribeFileBackups请求参数结构体
 *
 * @method integer getOffset() 获取<p>偏移量，默认0</p>
 * @method void setOffset(integer $Offset) 设置<p>偏移量，默认0</p>
 * @method integer getLimit() 获取<p>返回数量，默认20，最大100</p><p>取值范围：[1, 100]</p><p>默认值：20</p>
 * @method void setLimit(integer $Limit) 设置<p>返回数量，默认20，最大100</p><p>取值范围：[1, 100]</p><p>默认值：20</p>
 * @method string getOrderField() 获取<p>排序字段</p><p>枚举值：</p><ul><li>CreatedTime： 创建时间</li><li>CREATE_TIME： 创建时间</li></ul><p>默认值：CREATE_TIME</p>
 * @method void setOrderField(string $OrderField) 设置<p>排序字段</p><p>枚举值：</p><ul><li>CreatedTime： 创建时间</li><li>CREATE_TIME： 创建时间</li></ul><p>默认值：CREATE_TIME</p>
 * @method string getOrder() 获取<p>排序方式</p><p>枚举值：</p><ul><li>DESC： 降序排序</li><li>ASC： 升序排序</li></ul><p>默认值：DESC</p>
 * @method void setOrder(string $Order) 设置<p>排序方式</p><p>枚举值：</p><ul><li>DESC： 降序排序</li><li>ASC： 升序排序</li></ul><p>默认值：DESC</p>
 * @method array getFilters() 获取<p>过滤条件。</p><ul><li>backup-id - Array of String - 是否必填：否 - 按备份点ID过滤。</li><li>plan-id - Array of String - 是否必填：否 - 按备份计划ID过滤。</li><li>instance-id - Array of String - 是否必填：否 - 按备份点所属数据源过滤。支持两类取值：① 数据源ID（如 bs-xxx），按备份点创建时记录的数据源快照精确匹配，数据源移除后重新添加会生成新的数据源ID，新ID不会匹配到此前已创建的备份点；② 云资源ID，支持 CVM 实例ID（如 ins-xxx）、CFS 文件系统ID（如 cfs-xxx）、COS 存储桶名称，按资源匹配，同一资源多次添加为数据源所产生的备份点均会命中。多个取值之间为“或”关系。</li><li>resource-id - Array of String - 是否必填：否 - 按备份点所属数据源过滤。支持两类取值：① 数据源ID（如 bs-xxx），按备份点创建时记录的数据源快照精确匹配，数据源移除后重新添加会生成新的数据源ID，新ID不会匹配到此前已创建的备份点；② 云资源ID，支持 CVM 实例ID（如 ins-xxx）、CFS 文件系统ID（如 cfs-xxx）、COS 存储桶名称，按资源匹配，同一资源多次添加为数据源所产生的备份点均会命中。多个取值之间为“或”关系。</li><li>status - Array of String - 是否必填：否 - 按备份点状态过滤，支持状态码或状态名（不区分大小写），取值：0 或 NORMAL/SUCCESS（备份完成）、1 或 CREATING/RUNNING（备份中）、2 或 PARTIAL_SUCCESS（部分成功）、3 或 RESTORING（恢复中）、92 或 CANCELED/CANCELLED（已取消）、98 或 CREATE_FAILED/FAILED（创建失败）、101 或 TORECYCLE（待回收）。</li><li>backup-type - Array of String - 是否必填：否 - 按备份类型过滤，取值：full（全量备份）、inc（增量备份）。</li><li>resource-type - Array of String - 是否必填：否 - 按资源类型过滤，取值：CVM_AGENT（CVM 文件备份）、CFS_AGENT（文件系统备份）、COS_AGENT（COS 备份）。</li><li>backup-storage-id - Array of String - 是否必填：否 - 按备份库ID过滤。</li><li>auto-backup-policy-id - Array of String - 是否必填：否 - 按创建备份点的定期备份策略ID过滤。</li><li>product-type - Array of String - 是否必填：否 - 按产品存储类型过滤，取值：SD、HP、TB、TP、THP（文件系统存储类型），CVM_AGENT、COS_AGENT（非文件系统资源）。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded。</p>
 * @method void setFilters(array $Filters) 设置<p>过滤条件。</p><ul><li>backup-id - Array of String - 是否必填：否 - 按备份点ID过滤。</li><li>plan-id - Array of String - 是否必填：否 - 按备份计划ID过滤。</li><li>instance-id - Array of String - 是否必填：否 - 按备份点所属数据源过滤。支持两类取值：① 数据源ID（如 bs-xxx），按备份点创建时记录的数据源快照精确匹配，数据源移除后重新添加会生成新的数据源ID，新ID不会匹配到此前已创建的备份点；② 云资源ID，支持 CVM 实例ID（如 ins-xxx）、CFS 文件系统ID（如 cfs-xxx）、COS 存储桶名称，按资源匹配，同一资源多次添加为数据源所产生的备份点均会命中。多个取值之间为“或”关系。</li><li>resource-id - Array of String - 是否必填：否 - 按备份点所属数据源过滤。支持两类取值：① 数据源ID（如 bs-xxx），按备份点创建时记录的数据源快照精确匹配，数据源移除后重新添加会生成新的数据源ID，新ID不会匹配到此前已创建的备份点；② 云资源ID，支持 CVM 实例ID（如 ins-xxx）、CFS 文件系统ID（如 cfs-xxx）、COS 存储桶名称，按资源匹配，同一资源多次添加为数据源所产生的备份点均会命中。多个取值之间为“或”关系。</li><li>status - Array of String - 是否必填：否 - 按备份点状态过滤，支持状态码或状态名（不区分大小写），取值：0 或 NORMAL/SUCCESS（备份完成）、1 或 CREATING/RUNNING（备份中）、2 或 PARTIAL_SUCCESS（部分成功）、3 或 RESTORING（恢复中）、92 或 CANCELED/CANCELLED（已取消）、98 或 CREATE_FAILED/FAILED（创建失败）、101 或 TORECYCLE（待回收）。</li><li>backup-type - Array of String - 是否必填：否 - 按备份类型过滤，取值：full（全量备份）、inc（增量备份）。</li><li>resource-type - Array of String - 是否必填：否 - 按资源类型过滤，取值：CVM_AGENT（CVM 文件备份）、CFS_AGENT（文件系统备份）、COS_AGENT（COS 备份）。</li><li>backup-storage-id - Array of String - 是否必填：否 - 按备份库ID过滤。</li><li>auto-backup-policy-id - Array of String - 是否必填：否 - 按创建备份点的定期备份策略ID过滤。</li><li>product-type - Array of String - 是否必填：否 - 按产品存储类型过滤，取值：SD、HP、TB、TP、THP（文件系统存储类型），CVM_AGENT、COS_AGENT（非文件系统资源）。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded。</p>
 * @method string getResourceType() 获取<p>资源类型</p><p>枚举值：</p><ul><li>CVM_AGENT： CVM文件备份</li><li>CFS_AGENT： 文件系统备份</li><li>COS_AGENT： COS备份</li><li>LOCAL_CVM_AGENT： 云下本地虚拟机/物理机备份</li><li>LOCAL_CFS_AGENT： 云下本地NAS备份</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储备份</li></ul><p>默认值：CVM_AGENT</p>
 * @method void setResourceType(string $ResourceType) 设置<p>资源类型</p><p>枚举值：</p><ul><li>CVM_AGENT： CVM文件备份</li><li>CFS_AGENT： 文件系统备份</li><li>COS_AGENT： COS备份</li><li>LOCAL_CVM_AGENT： 云下本地虚拟机/物理机备份</li><li>LOCAL_CFS_AGENT： 云下本地NAS备份</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储备份</li></ul><p>默认值：CVM_AGENT</p>
 */
class DescribeFileBackupsRequest extends AbstractModel
{
    /**
     * @var integer <p>偏移量，默认0</p>
     */
    public $Offset;

    /**
     * @var integer <p>返回数量，默认20，最大100</p><p>取值范围：[1, 100]</p><p>默认值：20</p>
     */
    public $Limit;

    /**
     * @var string <p>排序字段</p><p>枚举值：</p><ul><li>CreatedTime： 创建时间</li><li>CREATE_TIME： 创建时间</li></ul><p>默认值：CREATE_TIME</p>
     */
    public $OrderField;

    /**
     * @var string <p>排序方式</p><p>枚举值：</p><ul><li>DESC： 降序排序</li><li>ASC： 升序排序</li></ul><p>默认值：DESC</p>
     */
    public $Order;

    /**
     * @var array <p>过滤条件。</p><ul><li>backup-id - Array of String - 是否必填：否 - 按备份点ID过滤。</li><li>plan-id - Array of String - 是否必填：否 - 按备份计划ID过滤。</li><li>instance-id - Array of String - 是否必填：否 - 按备份点所属数据源过滤。支持两类取值：① 数据源ID（如 bs-xxx），按备份点创建时记录的数据源快照精确匹配，数据源移除后重新添加会生成新的数据源ID，新ID不会匹配到此前已创建的备份点；② 云资源ID，支持 CVM 实例ID（如 ins-xxx）、CFS 文件系统ID（如 cfs-xxx）、COS 存储桶名称，按资源匹配，同一资源多次添加为数据源所产生的备份点均会命中。多个取值之间为“或”关系。</li><li>resource-id - Array of String - 是否必填：否 - 按备份点所属数据源过滤。支持两类取值：① 数据源ID（如 bs-xxx），按备份点创建时记录的数据源快照精确匹配，数据源移除后重新添加会生成新的数据源ID，新ID不会匹配到此前已创建的备份点；② 云资源ID，支持 CVM 实例ID（如 ins-xxx）、CFS 文件系统ID（如 cfs-xxx）、COS 存储桶名称，按资源匹配，同一资源多次添加为数据源所产生的备份点均会命中。多个取值之间为“或”关系。</li><li>status - Array of String - 是否必填：否 - 按备份点状态过滤，支持状态码或状态名（不区分大小写），取值：0 或 NORMAL/SUCCESS（备份完成）、1 或 CREATING/RUNNING（备份中）、2 或 PARTIAL_SUCCESS（部分成功）、3 或 RESTORING（恢复中）、92 或 CANCELED/CANCELLED（已取消）、98 或 CREATE_FAILED/FAILED（创建失败）、101 或 TORECYCLE（待回收）。</li><li>backup-type - Array of String - 是否必填：否 - 按备份类型过滤，取值：full（全量备份）、inc（增量备份）。</li><li>resource-type - Array of String - 是否必填：否 - 按资源类型过滤，取值：CVM_AGENT（CVM 文件备份）、CFS_AGENT（文件系统备份）、COS_AGENT（COS 备份）。</li><li>backup-storage-id - Array of String - 是否必填：否 - 按备份库ID过滤。</li><li>auto-backup-policy-id - Array of String - 是否必填：否 - 按创建备份点的定期备份策略ID过滤。</li><li>product-type - Array of String - 是否必填：否 - 按产品存储类型过滤，取值：SD、HP、TB、TP、THP（文件系统存储类型），CVM_AGENT、COS_AGENT（非文件系统资源）。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded。</p>
     */
    public $Filters;

    /**
     * @var string <p>资源类型</p><p>枚举值：</p><ul><li>CVM_AGENT： CVM文件备份</li><li>CFS_AGENT： 文件系统备份</li><li>COS_AGENT： COS备份</li><li>LOCAL_CVM_AGENT： 云下本地虚拟机/物理机备份</li><li>LOCAL_CFS_AGENT： 云下本地NAS备份</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储备份</li></ul><p>默认值：CVM_AGENT</p>
     */
    public $ResourceType;

    /**
     * @param integer $Offset <p>偏移量，默认0</p>
     * @param integer $Limit <p>返回数量，默认20，最大100</p><p>取值范围：[1, 100]</p><p>默认值：20</p>
     * @param string $OrderField <p>排序字段</p><p>枚举值：</p><ul><li>CreatedTime： 创建时间</li><li>CREATE_TIME： 创建时间</li></ul><p>默认值：CREATE_TIME</p>
     * @param string $Order <p>排序方式</p><p>枚举值：</p><ul><li>DESC： 降序排序</li><li>ASC： 升序排序</li></ul><p>默认值：DESC</p>
     * @param array $Filters <p>过滤条件。</p><ul><li>backup-id - Array of String - 是否必填：否 - 按备份点ID过滤。</li><li>plan-id - Array of String - 是否必填：否 - 按备份计划ID过滤。</li><li>instance-id - Array of String - 是否必填：否 - 按备份点所属数据源过滤。支持两类取值：① 数据源ID（如 bs-xxx），按备份点创建时记录的数据源快照精确匹配，数据源移除后重新添加会生成新的数据源ID，新ID不会匹配到此前已创建的备份点；② 云资源ID，支持 CVM 实例ID（如 ins-xxx）、CFS 文件系统ID（如 cfs-xxx）、COS 存储桶名称，按资源匹配，同一资源多次添加为数据源所产生的备份点均会命中。多个取值之间为“或”关系。</li><li>resource-id - Array of String - 是否必填：否 - 按备份点所属数据源过滤。支持两类取值：① 数据源ID（如 bs-xxx），按备份点创建时记录的数据源快照精确匹配，数据源移除后重新添加会生成新的数据源ID，新ID不会匹配到此前已创建的备份点；② 云资源ID，支持 CVM 实例ID（如 ins-xxx）、CFS 文件系统ID（如 cfs-xxx）、COS 存储桶名称，按资源匹配，同一资源多次添加为数据源所产生的备份点均会命中。多个取值之间为“或”关系。</li><li>status - Array of String - 是否必填：否 - 按备份点状态过滤，支持状态码或状态名（不区分大小写），取值：0 或 NORMAL/SUCCESS（备份完成）、1 或 CREATING/RUNNING（备份中）、2 或 PARTIAL_SUCCESS（部分成功）、3 或 RESTORING（恢复中）、92 或 CANCELED/CANCELLED（已取消）、98 或 CREATE_FAILED/FAILED（创建失败）、101 或 TORECYCLE（待回收）。</li><li>backup-type - Array of String - 是否必填：否 - 按备份类型过滤，取值：full（全量备份）、inc（增量备份）。</li><li>resource-type - Array of String - 是否必填：否 - 按资源类型过滤，取值：CVM_AGENT（CVM 文件备份）、CFS_AGENT（文件系统备份）、COS_AGENT（COS 备份）。</li><li>backup-storage-id - Array of String - 是否必填：否 - 按备份库ID过滤。</li><li>auto-backup-policy-id - Array of String - 是否必填：否 - 按创建备份点的定期备份策略ID过滤。</li><li>product-type - Array of String - 是否必填：否 - 按产品存储类型过滤，取值：SD、HP、TB、TP、THP（文件系统存储类型），CVM_AGENT、COS_AGENT（非文件系统资源）。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded。</p>
     * @param string $ResourceType <p>资源类型</p><p>枚举值：</p><ul><li>CVM_AGENT： CVM文件备份</li><li>CFS_AGENT： 文件系统备份</li><li>COS_AGENT： COS备份</li><li>LOCAL_CVM_AGENT： 云下本地虚拟机/物理机备份</li><li>LOCAL_CFS_AGENT： 云下本地NAS备份</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储备份</li></ul><p>默认值：CVM_AGENT</p>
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
        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("OrderField",$param) and $param["OrderField"] !== null) {
            $this->OrderField = $param["OrderField"];
        }

        if (array_key_exists("Order",$param) and $param["Order"] !== null) {
            $this->Order = $param["Order"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new FilterModel();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }
    }
}
