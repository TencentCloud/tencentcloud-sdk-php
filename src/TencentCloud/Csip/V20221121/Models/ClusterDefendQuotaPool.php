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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 集群防护额度池。额度由订单账号购买，订单账号与全部共享账号共用。
 *
 * @method boolean getHasOrder() 获取是否存在有效订单。true 表示存在有效订单（含正常、隔离、试用中），false 表示无有效订单，此时其余数值字段为 0、SharedAppList 为空数组。
 * @method void setHasOrder(boolean $HasOrder) 设置是否存在有效订单。true 表示存在有效订单（含正常、隔离、试用中），false 表示无有效订单，此时其余数值字段为 0、SharedAppList 为空数组。
 * @method boolean getIsTrial() 获取额度是否来自试用订单。true 表示试用中，此类额度不可共享、不可直接扩容，到期后额度失效。
 * @method void setIsTrial(boolean $IsTrial) 设置额度是否来自试用订单。true 表示试用中，此类额度不可共享、不可直接扩容，到期后额度失效。
 * @method boolean getElasticEnabled() 获取额度池订单是否已开启弹性扩容，与计费方式无关。主机池取订单的自动扩容总开关（预付费自动加购与后付费弹性两种模式都为已开启），容器池取容器弹性扩容开关。true 表示订单已开启弹性扩容，false 表示未开启，无有效订单时也为 false。该字段仅回显订单开关，超额部分是否可继续使用及是否按量计费，还取决于订单状态、到期时间与后付费资源开通情况，由开启防护的额度校验与计费链路判定。
 * @method void setElasticEnabled(boolean $ElasticEnabled) 设置额度池订单是否已开启弹性扩容，与计费方式无关。主机池取订单的自动扩容总开关（预付费自动加购与后付费弹性两种模式都为已开启），容器池取容器弹性扩容开关。true 表示订单已开启弹性扩容，false 表示未开启，无有效订单时也为 false。该字段仅回显订单开关，超额部分是否可继续使用及是否按量计费，还取决于订单状态、到期时间与后付费资源开通情况，由开启防护的额度校验与计费链路判定。
 * @method integer getOwnerAppID() 获取订单账号 AppID。无有效订单时为 0。
 * @method void setOwnerAppID(integer $OwnerAppID) 设置订单账号 AppID。无有效订单时为 0。
 * @method string getOwnerUin() 获取订单账号 UIN。无有效订单时为空字符串。
 * @method void setOwnerUin(string $OwnerUin) 设置订单账号 UIN。无有效订单时为空字符串。
 * @method string getOwnerNickName() 获取订单账号昵称。无有效订单时为空字符串。
 * @method void setOwnerNickName(string $OwnerNickName) 设置订单账号昵称。无有效订单时为空字符串。
 * @method boolean getCanExpand() 获取是否可直接扩容。true 表示当前登录账号为订单账号且订单非试用订单；false 表示需前往订单账号扩容或试用订单需先购买转正。
 * @method void setCanExpand(boolean $CanExpand) 设置是否可直接扩容。true 表示当前登录账号为订单账号且订单非试用订单；false 表示需前往订单账号扩容或试用订单需先购买转正。
 * @method integer getTotal() 获取购买量。主机旗舰版授权单位为个，容器防护核数单位为核。
 * @method void setTotal(integer $Total) 设置购买量。主机旗舰版授权单位为个，容器防护核数单位为核。
 * @method integer getUsed() 获取用量，为订单账号与全部共享账号的合计。主机旗舰版授权为已绑定授权数，单位为个；容器防护核数为已开启防护集群的计费核数之和（向上取整），单位为核。
 * @method void setUsed(integer $Used) 设置用量，为订单账号与全部共享账号的合计。主机旗舰版授权为已绑定授权数，单位为个；容器防护核数为已开启防护集群的计费核数之和（向上取整），单位为核。
 * @method integer getRemain() 获取剩余量，等于购买量减用量，最小为 0。
 * @method void setRemain(integer $Remain) 设置剩余量，等于购买量减用量，最小为 0。
 * @method array getSharedAppList() 获取共享账号列表，不含订单账号，不重复。无共享或无有效订单时为空数组。
 * @method void setSharedAppList(array $SharedAppList) 设置共享账号列表，不含订单账号，不重复。无共享或无有效订单时为空数组。
 */
class ClusterDefendQuotaPool extends AbstractModel
{
    /**
     * @var boolean 是否存在有效订单。true 表示存在有效订单（含正常、隔离、试用中），false 表示无有效订单，此时其余数值字段为 0、SharedAppList 为空数组。
     */
    public $HasOrder;

    /**
     * @var boolean 额度是否来自试用订单。true 表示试用中，此类额度不可共享、不可直接扩容，到期后额度失效。
     */
    public $IsTrial;

    /**
     * @var boolean 额度池订单是否已开启弹性扩容，与计费方式无关。主机池取订单的自动扩容总开关（预付费自动加购与后付费弹性两种模式都为已开启），容器池取容器弹性扩容开关。true 表示订单已开启弹性扩容，false 表示未开启，无有效订单时也为 false。该字段仅回显订单开关，超额部分是否可继续使用及是否按量计费，还取决于订单状态、到期时间与后付费资源开通情况，由开启防护的额度校验与计费链路判定。
     */
    public $ElasticEnabled;

    /**
     * @var integer 订单账号 AppID。无有效订单时为 0。
     */
    public $OwnerAppID;

    /**
     * @var string 订单账号 UIN。无有效订单时为空字符串。
     */
    public $OwnerUin;

    /**
     * @var string 订单账号昵称。无有效订单时为空字符串。
     */
    public $OwnerNickName;

    /**
     * @var boolean 是否可直接扩容。true 表示当前登录账号为订单账号且订单非试用订单；false 表示需前往订单账号扩容或试用订单需先购买转正。
     */
    public $CanExpand;

    /**
     * @var integer 购买量。主机旗舰版授权单位为个，容器防护核数单位为核。
     */
    public $Total;

    /**
     * @var integer 用量，为订单账号与全部共享账号的合计。主机旗舰版授权为已绑定授权数，单位为个；容器防护核数为已开启防护集群的计费核数之和（向上取整），单位为核。
     */
    public $Used;

    /**
     * @var integer 剩余量，等于购买量减用量，最小为 0。
     */
    public $Remain;

    /**
     * @var array 共享账号列表，不含订单账号，不重复。无共享或无有效订单时为空数组。
     */
    public $SharedAppList;

    /**
     * @param boolean $HasOrder 是否存在有效订单。true 表示存在有效订单（含正常、隔离、试用中），false 表示无有效订单，此时其余数值字段为 0、SharedAppList 为空数组。
     * @param boolean $IsTrial 额度是否来自试用订单。true 表示试用中，此类额度不可共享、不可直接扩容，到期后额度失效。
     * @param boolean $ElasticEnabled 额度池订单是否已开启弹性扩容，与计费方式无关。主机池取订单的自动扩容总开关（预付费自动加购与后付费弹性两种模式都为已开启），容器池取容器弹性扩容开关。true 表示订单已开启弹性扩容，false 表示未开启，无有效订单时也为 false。该字段仅回显订单开关，超额部分是否可继续使用及是否按量计费，还取决于订单状态、到期时间与后付费资源开通情况，由开启防护的额度校验与计费链路判定。
     * @param integer $OwnerAppID 订单账号 AppID。无有效订单时为 0。
     * @param string $OwnerUin 订单账号 UIN。无有效订单时为空字符串。
     * @param string $OwnerNickName 订单账号昵称。无有效订单时为空字符串。
     * @param boolean $CanExpand 是否可直接扩容。true 表示当前登录账号为订单账号且订单非试用订单；false 表示需前往订单账号扩容或试用订单需先购买转正。
     * @param integer $Total 购买量。主机旗舰版授权单位为个，容器防护核数单位为核。
     * @param integer $Used 用量，为订单账号与全部共享账号的合计。主机旗舰版授权为已绑定授权数，单位为个；容器防护核数为已开启防护集群的计费核数之和（向上取整），单位为核。
     * @param integer $Remain 剩余量，等于购买量减用量，最小为 0。
     * @param array $SharedAppList 共享账号列表，不含订单账号，不重复。无共享或无有效订单时为空数组。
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
        if (array_key_exists("HasOrder",$param) and $param["HasOrder"] !== null) {
            $this->HasOrder = $param["HasOrder"];
        }

        if (array_key_exists("IsTrial",$param) and $param["IsTrial"] !== null) {
            $this->IsTrial = $param["IsTrial"];
        }

        if (array_key_exists("ElasticEnabled",$param) and $param["ElasticEnabled"] !== null) {
            $this->ElasticEnabled = $param["ElasticEnabled"];
        }

        if (array_key_exists("OwnerAppID",$param) and $param["OwnerAppID"] !== null) {
            $this->OwnerAppID = $param["OwnerAppID"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }

        if (array_key_exists("OwnerNickName",$param) and $param["OwnerNickName"] !== null) {
            $this->OwnerNickName = $param["OwnerNickName"];
        }

        if (array_key_exists("CanExpand",$param) and $param["CanExpand"] !== null) {
            $this->CanExpand = $param["CanExpand"];
        }

        if (array_key_exists("Total",$param) and $param["Total"] !== null) {
            $this->Total = $param["Total"];
        }

        if (array_key_exists("Used",$param) and $param["Used"] !== null) {
            $this->Used = $param["Used"];
        }

        if (array_key_exists("Remain",$param) and $param["Remain"] !== null) {
            $this->Remain = $param["Remain"];
        }

        if (array_key_exists("SharedAppList",$param) and $param["SharedAppList"] !== null) {
            $this->SharedAppList = [];
            foreach ($param["SharedAppList"] as $key => $value){
                $obj = new ClusterDefendQuotaShareApp();
                $obj->deserialize($value);
                array_push($this->SharedAppList, $obj);
            }
        }
    }
}
