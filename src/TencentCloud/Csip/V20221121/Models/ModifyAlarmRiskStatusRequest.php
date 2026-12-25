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
 * ModifyAlarmRiskStatus请求参数结构体
 *
 * @method array getAlarmRiskIdSet() 获取<p>告警或者风险id</p>
 * @method void setAlarmRiskIdSet(array $AlarmRiskIdSet) 设置<p>告警或者风险id</p>
 * @method integer getAlarmRiskType() 获取<p>风险或告警状态  1 告警 2风险</p>
 * @method void setAlarmRiskType(integer $AlarmRiskType) 设置<p>风险或告警状态  1 告警 2风险</p>
 * @method integer getHandleStatus() 获取<p>处置状态</p>
 * @method void setHandleStatus(integer $HandleStatus) 设置<p>处置状态</p>
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 */
class ModifyAlarmRiskStatusRequest extends AbstractModel
{
    /**
     * @var array <p>告警或者风险id</p>
     */
    public $AlarmRiskIdSet;

    /**
     * @var integer <p>风险或告警状态  1 告警 2风险</p>
     */
    public $AlarmRiskType;

    /**
     * @var integer <p>处置状态</p>
     */
    public $HandleStatus;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @param array $AlarmRiskIdSet <p>告警或者风险id</p>
     * @param integer $AlarmRiskType <p>风险或告警状态  1 告警 2风险</p>
     * @param integer $HandleStatus <p>处置状态</p>
     * @param array $MemberId <p>集团账号的成员id</p>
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
        if (array_key_exists("AlarmRiskIdSet",$param) and $param["AlarmRiskIdSet"] !== null) {
            $this->AlarmRiskIdSet = [];
            foreach ($param["AlarmRiskIdSet"] as $key => $value){
                $obj = new CosAlarmRiskIdInfo();
                $obj->deserialize($value);
                array_push($this->AlarmRiskIdSet, $obj);
            }
        }

        if (array_key_exists("AlarmRiskType",$param) and $param["AlarmRiskType"] !== null) {
            $this->AlarmRiskType = $param["AlarmRiskType"];
        }

        if (array_key_exists("HandleStatus",$param) and $param["HandleStatus"] !== null) {
            $this->HandleStatus = $param["HandleStatus"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
