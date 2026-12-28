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
 * DescribeDrillPairs请求参数结构体
 *
 * @method string getDrillPairType() 获取要查询演练对的类型。枚举值：DISK / INSTANCE / CFS。
 * @method void setDrillPairType(string $DrillPairType) 设置要查询演练对的类型。枚举值：DISK / INSTANCE / CFS。
 * @method array getDrillPairIds() 获取要查询演练对ID列表。
 * @method void setDrillPairIds(array $DrillPairIds) 设置要查询演练对ID列表。
 * @method array getFilters() 获取<p>过滤条件。</p><ul><li>drill-pair-id - Array of String - 是否必填：否 - 按演练对ID过滤，取值格式为 drillpair-xxxxxxxx，格式非法将报错。</li><li>drill-pair-name - Array of String - 是否必填：否 - 按演练对名称过滤，模糊匹配，多个取值之间为“或”关系。</li><li>drill-pair-state - Array of String - 是否必填：否 - 按演练对状态过滤，取值：CREATING（演练中）、NORMAL（演练成功）、FAILED（演练失败）。取值非法将报错。</li><li>copy-pair-id - Array of String - 是否必填：否 - 按演练对所属复制对ID过滤，取值格式为 copypair-xxxxxxxx，格式非法将报错。</li><li>drill-group-id - Array of String - 是否必填：否 - 按演练组ID过滤，取值格式为 dg-xxxxxxxx，格式非法将报错。</li><li>protect-group-id - Array of String - 是否必填：否 - 按容灾保护组ID过滤，取值格式为 pg-xxxxxxxx，格式非法将报错。</li><li>disaster-recovery-site-pair-id - Array of String - 是否必填：否 - 按容灾站点对ID过滤，取值格式为 sitepair-xxxxxxxx，格式非法将报错。</li><li>source-resource-id - Array of String - 是否必填：否 - 按源端资源ID过滤，取值形态由入参 DrillPairType 决定：DISK 为云硬盘ID、CFS 为文件系统ID、INSTANCE 为实例ID。</li><li>target-resource-id - Array of String - 是否必填：否 - 按演练产生的资源ID过滤，取值形态同 source-resource-id。</li><li>disaster-recovery-type - Array of String - 是否必填：否 - 按容灾类型过滤，取值：CROSS_ZONE（跨可用区容灾）、CROSS_REGION（跨地域容灾）、CROSS_CLOUD（跨云容灾）。取值非法将报错。</li><li>source-zone - Array of String - 是否必填：否 - 按源端可用区过滤，取值为当前地域的可用区ID（如 ap-guangzhou-1），取值非法将报错。</li><li>target-zone - Array of String - 是否必填：否 - 按目标端可用区过滤，取值为可用区ID；因可能为其他地域的可用区，不做取值校验。</li><li>target-region - Array of String - 是否必填：否 - 按目标端地域过滤，取值为当前配置支持的地域ID，取值非法将报错。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded。</p>
 * @method void setFilters(array $Filters) 设置<p>过滤条件。</p><ul><li>drill-pair-id - Array of String - 是否必填：否 - 按演练对ID过滤，取值格式为 drillpair-xxxxxxxx，格式非法将报错。</li><li>drill-pair-name - Array of String - 是否必填：否 - 按演练对名称过滤，模糊匹配，多个取值之间为“或”关系。</li><li>drill-pair-state - Array of String - 是否必填：否 - 按演练对状态过滤，取值：CREATING（演练中）、NORMAL（演练成功）、FAILED（演练失败）。取值非法将报错。</li><li>copy-pair-id - Array of String - 是否必填：否 - 按演练对所属复制对ID过滤，取值格式为 copypair-xxxxxxxx，格式非法将报错。</li><li>drill-group-id - Array of String - 是否必填：否 - 按演练组ID过滤，取值格式为 dg-xxxxxxxx，格式非法将报错。</li><li>protect-group-id - Array of String - 是否必填：否 - 按容灾保护组ID过滤，取值格式为 pg-xxxxxxxx，格式非法将报错。</li><li>disaster-recovery-site-pair-id - Array of String - 是否必填：否 - 按容灾站点对ID过滤，取值格式为 sitepair-xxxxxxxx，格式非法将报错。</li><li>source-resource-id - Array of String - 是否必填：否 - 按源端资源ID过滤，取值形态由入参 DrillPairType 决定：DISK 为云硬盘ID、CFS 为文件系统ID、INSTANCE 为实例ID。</li><li>target-resource-id - Array of String - 是否必填：否 - 按演练产生的资源ID过滤，取值形态同 source-resource-id。</li><li>disaster-recovery-type - Array of String - 是否必填：否 - 按容灾类型过滤，取值：CROSS_ZONE（跨可用区容灾）、CROSS_REGION（跨地域容灾）、CROSS_CLOUD（跨云容灾）。取值非法将报错。</li><li>source-zone - Array of String - 是否必填：否 - 按源端可用区过滤，取值为当前地域的可用区ID（如 ap-guangzhou-1），取值非法将报错。</li><li>target-zone - Array of String - 是否必填：否 - 按目标端可用区过滤，取值为可用区ID；因可能为其他地域的可用区，不做取值校验。</li><li>target-region - Array of String - 是否必填：否 - 按目标端地域过滤，取值为当前配置支持的地域ID，取值非法将报错。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded。</p>
 * @method integer getOffset() 获取偏移量，默认为0。关于Offset的更进一步介绍请参考 API 简介中的相关小节。
 * @method void setOffset(integer $Offset) 设置偏移量，默认为0。关于Offset的更进一步介绍请参考 API 简介中的相关小节。
 * @method integer getLimit() 获取返回数量，默认为20，最大值为100。关于Limit的更进一步介绍请参考 API 简介中的相关小节。
 * @method void setLimit(integer $Limit) 设置返回数量，默认为20，最大值为100。关于Limit的更进一步介绍请参考 API 简介中的相关小节。
 * @method string getOrder() 获取输出结果按升序还是降序。枚举值：ASC / DESC。
 * @method void setOrder(string $Order) 设置输出结果按升序还是降序。枚举值：ASC / DESC。
 * @method string getOrderField() 获取输出结果的排序字段。枚举值：CREATE_TIME / END_TIME。
 * @method void setOrderField(string $OrderField) 设置输出结果的排序字段。枚举值：CREATE_TIME / END_TIME。
 */
class DescribeDrillPairsRequest extends AbstractModel
{
    /**
     * @var string 要查询演练对的类型。枚举值：DISK / INSTANCE / CFS。
     */
    public $DrillPairType;

    /**
     * @var array 要查询演练对ID列表。
     */
    public $DrillPairIds;

    /**
     * @var array <p>过滤条件。</p><ul><li>drill-pair-id - Array of String - 是否必填：否 - 按演练对ID过滤，取值格式为 drillpair-xxxxxxxx，格式非法将报错。</li><li>drill-pair-name - Array of String - 是否必填：否 - 按演练对名称过滤，模糊匹配，多个取值之间为“或”关系。</li><li>drill-pair-state - Array of String - 是否必填：否 - 按演练对状态过滤，取值：CREATING（演练中）、NORMAL（演练成功）、FAILED（演练失败）。取值非法将报错。</li><li>copy-pair-id - Array of String - 是否必填：否 - 按演练对所属复制对ID过滤，取值格式为 copypair-xxxxxxxx，格式非法将报错。</li><li>drill-group-id - Array of String - 是否必填：否 - 按演练组ID过滤，取值格式为 dg-xxxxxxxx，格式非法将报错。</li><li>protect-group-id - Array of String - 是否必填：否 - 按容灾保护组ID过滤，取值格式为 pg-xxxxxxxx，格式非法将报错。</li><li>disaster-recovery-site-pair-id - Array of String - 是否必填：否 - 按容灾站点对ID过滤，取值格式为 sitepair-xxxxxxxx，格式非法将报错。</li><li>source-resource-id - Array of String - 是否必填：否 - 按源端资源ID过滤，取值形态由入参 DrillPairType 决定：DISK 为云硬盘ID、CFS 为文件系统ID、INSTANCE 为实例ID。</li><li>target-resource-id - Array of String - 是否必填：否 - 按演练产生的资源ID过滤，取值形态同 source-resource-id。</li><li>disaster-recovery-type - Array of String - 是否必填：否 - 按容灾类型过滤，取值：CROSS_ZONE（跨可用区容灾）、CROSS_REGION（跨地域容灾）、CROSS_CLOUD（跨云容灾）。取值非法将报错。</li><li>source-zone - Array of String - 是否必填：否 - 按源端可用区过滤，取值为当前地域的可用区ID（如 ap-guangzhou-1），取值非法将报错。</li><li>target-zone - Array of String - 是否必填：否 - 按目标端可用区过滤，取值为可用区ID；因可能为其他地域的可用区，不做取值校验。</li><li>target-region - Array of String - 是否必填：否 - 按目标端地域过滤，取值为当前配置支持的地域ID，取值非法将报错。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded。</p>
     */
    public $Filters;

    /**
     * @var integer 偏移量，默认为0。关于Offset的更进一步介绍请参考 API 简介中的相关小节。
     */
    public $Offset;

    /**
     * @var integer 返回数量，默认为20，最大值为100。关于Limit的更进一步介绍请参考 API 简介中的相关小节。
     */
    public $Limit;

    /**
     * @var string 输出结果按升序还是降序。枚举值：ASC / DESC。
     */
    public $Order;

    /**
     * @var string 输出结果的排序字段。枚举值：CREATE_TIME / END_TIME。
     */
    public $OrderField;

    /**
     * @param string $DrillPairType 要查询演练对的类型。枚举值：DISK / INSTANCE / CFS。
     * @param array $DrillPairIds 要查询演练对ID列表。
     * @param array $Filters <p>过滤条件。</p><ul><li>drill-pair-id - Array of String - 是否必填：否 - 按演练对ID过滤，取值格式为 drillpair-xxxxxxxx，格式非法将报错。</li><li>drill-pair-name - Array of String - 是否必填：否 - 按演练对名称过滤，模糊匹配，多个取值之间为“或”关系。</li><li>drill-pair-state - Array of String - 是否必填：否 - 按演练对状态过滤，取值：CREATING（演练中）、NORMAL（演练成功）、FAILED（演练失败）。取值非法将报错。</li><li>copy-pair-id - Array of String - 是否必填：否 - 按演练对所属复制对ID过滤，取值格式为 copypair-xxxxxxxx，格式非法将报错。</li><li>drill-group-id - Array of String - 是否必填：否 - 按演练组ID过滤，取值格式为 dg-xxxxxxxx，格式非法将报错。</li><li>protect-group-id - Array of String - 是否必填：否 - 按容灾保护组ID过滤，取值格式为 pg-xxxxxxxx，格式非法将报错。</li><li>disaster-recovery-site-pair-id - Array of String - 是否必填：否 - 按容灾站点对ID过滤，取值格式为 sitepair-xxxxxxxx，格式非法将报错。</li><li>source-resource-id - Array of String - 是否必填：否 - 按源端资源ID过滤，取值形态由入参 DrillPairType 决定：DISK 为云硬盘ID、CFS 为文件系统ID、INSTANCE 为实例ID。</li><li>target-resource-id - Array of String - 是否必填：否 - 按演练产生的资源ID过滤，取值形态同 source-resource-id。</li><li>disaster-recovery-type - Array of String - 是否必填：否 - 按容灾类型过滤，取值：CROSS_ZONE（跨可用区容灾）、CROSS_REGION（跨地域容灾）、CROSS_CLOUD（跨云容灾）。取值非法将报错。</li><li>source-zone - Array of String - 是否必填：否 - 按源端可用区过滤，取值为当前地域的可用区ID（如 ap-guangzhou-1），取值非法将报错。</li><li>target-zone - Array of String - 是否必填：否 - 按目标端可用区过滤，取值为可用区ID；因可能为其他地域的可用区，不做取值校验。</li><li>target-region - Array of String - 是否必填：否 - 按目标端地域过滤，取值为当前配置支持的地域ID，取值非法将报错。</li></ul><p>说明：单个过滤条件的 Values 数量上限为 100，超出将返回 InvalidParameterValue.LimitExceeded。</p>
     * @param integer $Offset 偏移量，默认为0。关于Offset的更进一步介绍请参考 API 简介中的相关小节。
     * @param integer $Limit 返回数量，默认为20，最大值为100。关于Limit的更进一步介绍请参考 API 简介中的相关小节。
     * @param string $Order 输出结果按升序还是降序。枚举值：ASC / DESC。
     * @param string $OrderField 输出结果的排序字段。枚举值：CREATE_TIME / END_TIME。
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
        if (array_key_exists("DrillPairType",$param) and $param["DrillPairType"] !== null) {
            $this->DrillPairType = $param["DrillPairType"];
        }

        if (array_key_exists("DrillPairIds",$param) and $param["DrillPairIds"] !== null) {
            $this->DrillPairIds = $param["DrillPairIds"];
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
