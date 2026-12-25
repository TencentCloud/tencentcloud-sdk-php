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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyPlatformMiddleware返回参数结构体
 *
 * @method string getZoneId() 获取<p>工作空间ID。</p>
 * @method void setZoneId(string $ZoneId) 设置<p>工作空间ID。</p>
 * @method string getFileName() 获取<p>上传的中间件文件名。</p>
 * @method void setFileName(string $FileName) 设置<p>上传的中间件文件名。</p>
 * @method integer getFileSize() 获取<p>文件大小。</p>
 * @method void setFileSize(integer $FileSize) 设置<p>文件大小。</p>
 * @method string getModifiedOn() 获取<p>最后一次上传时间。</p>
 * @method void setModifiedOn(string $ModifiedOn) 设置<p>最后一次上传时间。</p>
 * @method boolean getPublished() 获取<p>平台中间件生效状态。</p><p>枚举值：</p><ul><li>true： 已生效</li><li>false： 未生效</li></ul>
 * @method void setPublished(boolean $Published) 设置<p>平台中间件生效状态。</p><p>枚举值：</p><ul><li>true： 已生效</li><li>false： 未生效</li></ul>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class ModifyPlatformMiddlewareResponse extends AbstractModel
{
    /**
     * @var string <p>工作空间ID。</p>
     */
    public $ZoneId;

    /**
     * @var string <p>上传的中间件文件名。</p>
     */
    public $FileName;

    /**
     * @var integer <p>文件大小。</p>
     */
    public $FileSize;

    /**
     * @var string <p>最后一次上传时间。</p>
     */
    public $ModifiedOn;

    /**
     * @var boolean <p>平台中间件生效状态。</p><p>枚举值：</p><ul><li>true： 已生效</li><li>false： 未生效</li></ul>
     */
    public $Published;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $ZoneId <p>工作空间ID。</p>
     * @param string $FileName <p>上传的中间件文件名。</p>
     * @param integer $FileSize <p>文件大小。</p>
     * @param string $ModifiedOn <p>最后一次上传时间。</p>
     * @param boolean $Published <p>平台中间件生效状态。</p><p>枚举值：</p><ul><li>true： 已生效</li><li>false： 未生效</li></ul>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("FileName",$param) and $param["FileName"] !== null) {
            $this->FileName = $param["FileName"];
        }

        if (array_key_exists("FileSize",$param) and $param["FileSize"] !== null) {
            $this->FileSize = $param["FileSize"];
        }

        if (array_key_exists("ModifiedOn",$param) and $param["ModifiedOn"] !== null) {
            $this->ModifiedOn = $param["ModifiedOn"];
        }

        if (array_key_exists("Published",$param) and $param["Published"] !== null) {
            $this->Published = $param["Published"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
