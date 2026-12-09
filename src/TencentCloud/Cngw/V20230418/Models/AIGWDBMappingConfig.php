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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 数据库映射配置
 *
 * @method string getMode() 获取<p>映射模式</p><p>枚举值：</p><ul><li>table： 表级</li><li>database： 库级</li></ul>
 * @method void setMode(string $Mode) 设置<p>映射模式</p><p>枚举值：</p><ul><li>table： 表级</li><li>database： 库级</li></ul>
 * @method string getSourceId() 获取<p>数据库服务来源 ID</p>
 * @method void setSourceId(string $SourceId) 设置<p>数据库服务来源 ID</p>
 * @method string getDatabase() 获取<p>绑定的库名</p>
 * @method void setDatabase(string $Database) 设置<p>绑定的库名</p>
 * @method string getSourceName() 获取<p>来源显示名</p>
 * @method void setSourceName(string $SourceName) 设置<p>来源显示名</p>
 */
class AIGWDBMappingConfig extends AbstractModel
{
    /**
     * @var string <p>映射模式</p><p>枚举值：</p><ul><li>table： 表级</li><li>database： 库级</li></ul>
     */
    public $Mode;

    /**
     * @var string <p>数据库服务来源 ID</p>
     */
    public $SourceId;

    /**
     * @var string <p>绑定的库名</p>
     */
    public $Database;

    /**
     * @var string <p>来源显示名</p>
     */
    public $SourceName;

    /**
     * @param string $Mode <p>映射模式</p><p>枚举值：</p><ul><li>table： 表级</li><li>database： 库级</li></ul>
     * @param string $SourceId <p>数据库服务来源 ID</p>
     * @param string $Database <p>绑定的库名</p>
     * @param string $SourceName <p>来源显示名</p>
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
        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("SourceId",$param) and $param["SourceId"] !== null) {
            $this->SourceId = $param["SourceId"];
        }

        if (array_key_exists("Database",$param) and $param["Database"] !== null) {
            $this->Database = $param["Database"];
        }

        if (array_key_exists("SourceName",$param) and $param["SourceName"] !== null) {
            $this->SourceName = $param["SourceName"];
        }
    }
}
