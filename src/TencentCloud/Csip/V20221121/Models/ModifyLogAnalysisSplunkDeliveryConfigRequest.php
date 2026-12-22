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
 * ModifyLogAnalysisSplunkDeliveryConfig请求参数结构体
 *
 * @method LogAnalysisSplunkConfig getSPLUNKConfig() 获取<p>SPLUNK 投递接入配置</p>
 * @method void setSPLUNKConfig(LogAnalysisSplunkConfig $SPLUNKConfig) 设置<p>SPLUNK 投递接入配置</p>
 * @method array getDeliveryConfigs() 获取<p>投递配置详情</p>
 * @method void setDeliveryConfigs(array $DeliveryConfigs) 设置<p>投递配置详情</p>
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 * @method array getSourceAppIds() 获取<p>多账号场景下数据来源成员AppId列表</p>
 * @method void setSourceAppIds(array $SourceAppIds) 设置<p>多账号场景下数据来源成员AppId列表</p>
 */
class ModifyLogAnalysisSplunkDeliveryConfigRequest extends AbstractModel
{
    /**
     * @var LogAnalysisSplunkConfig <p>SPLUNK 投递接入配置</p>
     */
    public $SPLUNKConfig;

    /**
     * @var array <p>投递配置详情</p>
     */
    public $DeliveryConfigs;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @var array <p>多账号场景下数据来源成员AppId列表</p>
     */
    public $SourceAppIds;

    /**
     * @param LogAnalysisSplunkConfig $SPLUNKConfig <p>SPLUNK 投递接入配置</p>
     * @param array $DeliveryConfigs <p>投递配置详情</p>
     * @param array $MemberId <p>集团账号的成员id</p>
     * @param array $SourceAppIds <p>多账号场景下数据来源成员AppId列表</p>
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
        if (array_key_exists("SPLUNKConfig",$param) and $param["SPLUNKConfig"] !== null) {
            $this->SPLUNKConfig = new LogAnalysisSplunkConfig();
            $this->SPLUNKConfig->deserialize($param["SPLUNKConfig"]);
        }

        if (array_key_exists("DeliveryConfigs",$param) and $param["DeliveryConfigs"] !== null) {
            $this->DeliveryConfigs = [];
            foreach ($param["DeliveryConfigs"] as $key => $value){
                $obj = new LogAnalysisDeliveryConfig();
                $obj->deserialize($value);
                array_push($this->DeliveryConfigs, $obj);
            }
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("SourceAppIds",$param) and $param["SourceAppIds"] !== null) {
            $this->SourceAppIds = $param["SourceAppIds"];
        }
    }
}
