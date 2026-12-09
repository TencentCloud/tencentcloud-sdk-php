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
namespace TencentCloud\Scf\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * GetLayerVersion返回参数结构体
 *
 * @method array getCompatibleRuntimes() 获取<p>适配的运行时</p>
 * @method void setCompatibleRuntimes(array $CompatibleRuntimes) 设置<p>适配的运行时</p>
 * @method string getCodeSha256() 获取<p>层中版本文件的SHA256编码</p>
 * @method void setCodeSha256(string $CodeSha256) 设置<p>层中版本文件的SHA256编码</p>
 * @method string getLocation() 获取<p>层中版本文件的下载地址</p>
 * @method void setLocation(string $Location) 设置<p>层中版本文件的下载地址</p>
 * @method string getAddTime() 获取版本的创建时间
 * @method void setAddTime(string $AddTime) 设置版本的创建时间
 * @method string getDescription() 获取版本的描述信息
 * @method void setDescription(string $Description) 设置版本的描述信息
 * @method string getLicenseInfo() 获取许可证信息
 * @method void setLicenseInfo(string $LicenseInfo) 设置许可证信息
 * @method integer getLayerVersion() 获取<p>版本号</p>
 * @method void setLayerVersion(integer $LayerVersion) 设置<p>版本号</p>
 * @method string getLayerName() 获取<p>层名称</p>
 * @method void setLayerName(string $LayerName) 设置<p>层名称</p>
 * @method string getStatus() 获取层的具体版本当前状态，状态值[参考此处](https://cloud.tencent.com/document/product/583/115197#.E5.B1.82.EF.BC.88Layer.EF.BC.89.E7.8A.B6.E6.80.81)
 * @method void setStatus(string $Status) 设置层的具体版本当前状态，状态值[参考此处](https://cloud.tencent.com/document/product/583/115197#.E5.B1.82.EF.BC.88Layer.EF.BC.89.E7.8A.B6.E6.80.81)
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class GetLayerVersionResponse extends AbstractModel
{
    /**
     * @var array <p>适配的运行时</p>
     */
    public $CompatibleRuntimes;

    /**
     * @var string <p>层中版本文件的SHA256编码</p>
     */
    public $CodeSha256;

    /**
     * @var string <p>层中版本文件的下载地址</p>
     */
    public $Location;

    /**
     * @var string 版本的创建时间
     */
    public $AddTime;

    /**
     * @var string 版本的描述信息
     */
    public $Description;

    /**
     * @var string 许可证信息
     */
    public $LicenseInfo;

    /**
     * @var integer <p>版本号</p>
     */
    public $LayerVersion;

    /**
     * @var string <p>层名称</p>
     */
    public $LayerName;

    /**
     * @var string 层的具体版本当前状态，状态值[参考此处](https://cloud.tencent.com/document/product/583/115197#.E5.B1.82.EF.BC.88Layer.EF.BC.89.E7.8A.B6.E6.80.81)
     */
    public $Status;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $CompatibleRuntimes <p>适配的运行时</p>
     * @param string $CodeSha256 <p>层中版本文件的SHA256编码</p>
     * @param string $Location <p>层中版本文件的下载地址</p>
     * @param string $AddTime 版本的创建时间
     * @param string $Description 版本的描述信息
     * @param string $LicenseInfo 许可证信息
     * @param integer $LayerVersion <p>版本号</p>
     * @param string $LayerName <p>层名称</p>
     * @param string $Status 层的具体版本当前状态，状态值[参考此处](https://cloud.tencent.com/document/product/583/115197#.E5.B1.82.EF.BC.88Layer.EF.BC.89.E7.8A.B6.E6.80.81)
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
        if (array_key_exists("CompatibleRuntimes",$param) and $param["CompatibleRuntimes"] !== null) {
            $this->CompatibleRuntimes = $param["CompatibleRuntimes"];
        }

        if (array_key_exists("CodeSha256",$param) and $param["CodeSha256"] !== null) {
            $this->CodeSha256 = $param["CodeSha256"];
        }

        if (array_key_exists("Location",$param) and $param["Location"] !== null) {
            $this->Location = $param["Location"];
        }

        if (array_key_exists("AddTime",$param) and $param["AddTime"] !== null) {
            $this->AddTime = $param["AddTime"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("LicenseInfo",$param) and $param["LicenseInfo"] !== null) {
            $this->LicenseInfo = $param["LicenseInfo"];
        }

        if (array_key_exists("LayerVersion",$param) and $param["LayerVersion"] !== null) {
            $this->LayerVersion = $param["LayerVersion"];
        }

        if (array_key_exists("LayerName",$param) and $param["LayerName"] !== null) {
            $this->LayerName = $param["LayerName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
