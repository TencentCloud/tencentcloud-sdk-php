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
 * DescribeLogAnalysisKafkaDelivery返回参数结构体
 *
 * @method array getSourceAppIds() 获取<p>多账号场景下数据来源成员AppId列表</p>
 * @method void setSourceAppIds(array $SourceAppIds) 设置<p>多账号场景下数据来源成员AppId列表</p>
 * @method KafkaConfigDetailV2 getKafkaConfig() 获取<p>kafka接入配置</p>
 * @method void setKafkaConfig(KafkaConfigDetailV2 $KafkaConfig) 设置<p>kafka接入配置</p>
 * @method array getDeliveryCategories() 获取<p>按日志分类聚合的投递配置</p>
 * @method void setDeliveryCategories(array $DeliveryCategories) 设置<p>按日志分类聚合的投递配置</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeLogAnalysisKafkaDeliveryResponse extends AbstractModel
{
    /**
     * @var array <p>多账号场景下数据来源成员AppId列表</p>
     */
    public $SourceAppIds;

    /**
     * @var KafkaConfigDetailV2 <p>kafka接入配置</p>
     */
    public $KafkaConfig;

    /**
     * @var array <p>按日志分类聚合的投递配置</p>
     */
    public $DeliveryCategories;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $SourceAppIds <p>多账号场景下数据来源成员AppId列表</p>
     * @param KafkaConfigDetailV2 $KafkaConfig <p>kafka接入配置</p>
     * @param array $DeliveryCategories <p>按日志分类聚合的投递配置</p>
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
        if (array_key_exists("SourceAppIds",$param) and $param["SourceAppIds"] !== null) {
            $this->SourceAppIds = $param["SourceAppIds"];
        }

        if (array_key_exists("KafkaConfig",$param) and $param["KafkaConfig"] !== null) {
            $this->KafkaConfig = new KafkaConfigDetailV2();
            $this->KafkaConfig->deserialize($param["KafkaConfig"]);
        }

        if (array_key_exists("DeliveryCategories",$param) and $param["DeliveryCategories"] !== null) {
            $this->DeliveryCategories = [];
            foreach ($param["DeliveryCategories"] as $key => $value){
                $obj = new LogAnalysisDeliveryCategory();
                $obj->deserialize($value);
                array_push($this->DeliveryCategories, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
