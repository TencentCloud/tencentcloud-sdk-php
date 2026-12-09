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
namespace TencentCloud\Cloudapp\V20220530\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeCloudappLicense返回参数结构体
 *
 * @method License getMainLicense() 获取<p>主商品 License 信息</p>
 * @method void setMainLicense(License $MainLicense) 设置<p>主商品 License 信息</p>
 * @method array getAdditionLicenseList() 获取<p>增购项 License 信息</p>
 * @method void setAdditionLicenseList(array $AdditionLicenseList) 设置<p>增购项 License 信息</p>
 * @method array getDosageItems() 获取<p>按量计费项信息</p>
 * @method void setDosageItems(array $DosageItems) 设置<p>按量计费项信息</p>
 * @method array getResourcePacks() 获取<p>资源包信息</p>
 * @method void setResourcePacks(array $ResourcePacks) 设置<p>资源包信息</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeCloudappLicenseResponse extends AbstractModel
{
    /**
     * @var License <p>主商品 License 信息</p>
     */
    public $MainLicense;

    /**
     * @var array <p>增购项 License 信息</p>
     */
    public $AdditionLicenseList;

    /**
     * @var array <p>按量计费项信息</p>
     */
    public $DosageItems;

    /**
     * @var array <p>资源包信息</p>
     */
    public $ResourcePacks;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param License $MainLicense <p>主商品 License 信息</p>
     * @param array $AdditionLicenseList <p>增购项 License 信息</p>
     * @param array $DosageItems <p>按量计费项信息</p>
     * @param array $ResourcePacks <p>资源包信息</p>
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
        if (array_key_exists("MainLicense",$param) and $param["MainLicense"] !== null) {
            $this->MainLicense = new License();
            $this->MainLicense->deserialize($param["MainLicense"]);
        }

        if (array_key_exists("AdditionLicenseList",$param) and $param["AdditionLicenseList"] !== null) {
            $this->AdditionLicenseList = [];
            foreach ($param["AdditionLicenseList"] as $key => $value){
                $obj = new License();
                $obj->deserialize($value);
                array_push($this->AdditionLicenseList, $obj);
            }
        }

        if (array_key_exists("DosageItems",$param) and $param["DosageItems"] !== null) {
            $this->DosageItems = [];
            foreach ($param["DosageItems"] as $key => $value){
                $obj = new DosageInfo();
                $obj->deserialize($value);
                array_push($this->DosageItems, $obj);
            }
        }

        if (array_key_exists("ResourcePacks",$param) and $param["ResourcePacks"] !== null) {
            $this->ResourcePacks = [];
            foreach ($param["ResourcePacks"] as $key => $value){
                $obj = new ResourcePackLicense();
                $obj->deserialize($value);
                array_push($this->ResourcePacks, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
