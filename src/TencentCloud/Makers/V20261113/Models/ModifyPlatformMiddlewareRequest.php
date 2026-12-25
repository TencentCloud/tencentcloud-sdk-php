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
 * ModifyPlatformMiddleware请求参数结构体
 *
 * @method string getZoneId() 获取<p>工作空间ID。</p>
 * @method void setZoneId(string $ZoneId) 设置<p>工作空间ID。</p>
 * @method string getFileName() 获取<p>上传的中间件文件名。</p>
 * @method void setFileName(string $FileName) 设置<p>上传的中间件文件名。</p>
 * @method string getSourceKey() 获取<p>DescribePlatformMiddlewareToken 返回的 SourceKey。<br>调用此接口前请务必先使用上述接口查询COS临时秘钥后再将中间件内容传至平台COS桶。</p>
 * @method void setSourceKey(string $SourceKey) 设置<p>DescribePlatformMiddlewareToken 返回的 SourceKey。<br>调用此接口前请务必先使用上述接口查询COS临时秘钥后再将中间件内容传至平台COS桶。</p>
 */
class ModifyPlatformMiddlewareRequest extends AbstractModel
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
     * @var string <p>DescribePlatformMiddlewareToken 返回的 SourceKey。<br>调用此接口前请务必先使用上述接口查询COS临时秘钥后再将中间件内容传至平台COS桶。</p>
     */
    public $SourceKey;

    /**
     * @param string $ZoneId <p>工作空间ID。</p>
     * @param string $FileName <p>上传的中间件文件名。</p>
     * @param string $SourceKey <p>DescribePlatformMiddlewareToken 返回的 SourceKey。<br>调用此接口前请务必先使用上述接口查询COS临时秘钥后再将中间件内容传至平台COS桶。</p>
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

        if (array_key_exists("SourceKey",$param) and $param["SourceKey"] !== null) {
            $this->SourceKey = $param["SourceKey"];
        }
    }
}
