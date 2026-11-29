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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SQL脚本存储信息
 *
 * @method string getContent() 获取<p>SQL脚本内容，Content 必须改传 base64</p>
 * @method void setContent(string $Content) 设置<p>SQL脚本内容，Content 必须改传 base64</p>
 * @method string getStoragePath() 获取<p>存储path</p>
 * @method void setStoragePath(string $StoragePath) 设置<p>存储path</p>
 * @method integer getStorageType() 获取<p>存储类型，参考 platform_business.Workspace.StorageType</p><p>枚举值：</p><ul><li>1： 读/写请求中携带文件内容</li><li>2： 存储是cos</li></ul>
 * @method void setStorageType(integer $StorageType) 设置<p>存储类型，参考 platform_business.Workspace.StorageType</p><p>枚举值：</p><ul><li>1： 读/写请求中携带文件内容</li><li>2： 存储是cos</li></ul>
 */
class QueryStorage extends AbstractModel
{
    /**
     * @var string <p>SQL脚本内容，Content 必须改传 base64</p>
     */
    public $Content;

    /**
     * @var string <p>存储path</p>
     */
    public $StoragePath;

    /**
     * @var integer <p>存储类型，参考 platform_business.Workspace.StorageType</p><p>枚举值：</p><ul><li>1： 读/写请求中携带文件内容</li><li>2： 存储是cos</li></ul>
     */
    public $StorageType;

    /**
     * @param string $Content <p>SQL脚本内容，Content 必须改传 base64</p>
     * @param string $StoragePath <p>存储path</p>
     * @param integer $StorageType <p>存储类型，参考 platform_business.Workspace.StorageType</p><p>枚举值：</p><ul><li>1： 读/写请求中携带文件内容</li><li>2： 存储是cos</li></ul>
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
        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("StoragePath",$param) and $param["StoragePath"] !== null) {
            $this->StoragePath = $param["StoragePath"];
        }

        if (array_key_exists("StorageType",$param) and $param["StorageType"] !== null) {
            $this->StorageType = $param["StorageType"];
        }
    }
}
