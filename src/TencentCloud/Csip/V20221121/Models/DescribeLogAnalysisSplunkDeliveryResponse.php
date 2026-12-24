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
 * DescribeLogAnalysisSplunkDelivery返回参数结构体
 *
 * @method LogAnalysisSplunkConfig getSPLUNKConfig() 获取<p>SPLUNK 投递接入配置</p>
 * @method void setSPLUNKConfig(LogAnalysisSplunkConfig $SPLUNKConfig) 设置<p>SPLUNK 投递接入配置</p>
 * @method array getDeliveryConfigs() 获取<p>投递配置详情</p>
 * @method void setDeliveryConfigs(array $DeliveryConfigs) 设置<p>投递配置详情</p>
 * @method array getSourceAppIds() 获取<p>多账号场景下数据来源成员AppId列表</p>
 * @method void setSourceAppIds(array $SourceAppIds) 设置<p>多账号场景下数据来源成员AppId列表</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeLogAnalysisSplunkDeliveryResponse extends AbstractModel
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
     * @var array <p>多账号场景下数据来源成员AppId列表</p>
     */
    public $SourceAppIds;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param LogAnalysisSplunkConfig $SPLUNKConfig <p>SPLUNK 投递接入配置</p>
     * @param array $DeliveryConfigs <p>投递配置详情</p>
     * @param array $SourceAppIds <p>多账号场景下数据来源成员AppId列表</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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

        if (array_key_exists("SourceAppIds",$param) and $param["SourceAppIds"] !== null) {
            $this->SourceAppIds = $param["SourceAppIds"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
