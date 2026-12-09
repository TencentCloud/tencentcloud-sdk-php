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
 * 数据库工具配置
 *
 * @method string getSqlTemplate() 获取<p>参数化 SQL 模板</p>
 * @method void setSqlTemplate(string $SqlTemplate) 设置<p>参数化 SQL 模板</p>
 * @method array getParams() 获取<p>执行器参数定义</p>
 * @method void setParams(array $Params) 设置<p>执行器参数定义</p>
 * @method string getDatabase() 获取<p>从模板反解出的库名</p>
 * @method void setDatabase(string $Database) 设置<p>从模板反解出的库名</p>
 * @method string getTable() 获取<p>从模板反解出的表名</p>
 * @method void setTable(string $Table) 设置<p>从模板反解出的表名</p>
 */
class AIGWMCPToolDBConfig extends AbstractModel
{
    /**
     * @var string <p>参数化 SQL 模板</p>
     */
    public $SqlTemplate;

    /**
     * @var array <p>执行器参数定义</p>
     */
    public $Params;

    /**
     * @var string <p>从模板反解出的库名</p>
     */
    public $Database;

    /**
     * @var string <p>从模板反解出的表名</p>
     */
    public $Table;

    /**
     * @param string $SqlTemplate <p>参数化 SQL 模板</p>
     * @param array $Params <p>执行器参数定义</p>
     * @param string $Database <p>从模板反解出的库名</p>
     * @param string $Table <p>从模板反解出的表名</p>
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
        if (array_key_exists("SqlTemplate",$param) and $param["SqlTemplate"] !== null) {
            $this->SqlTemplate = $param["SqlTemplate"];
        }

        if (array_key_exists("Params",$param) and $param["Params"] !== null) {
            $this->Params = [];
            foreach ($param["Params"] as $key => $value){
                $obj = new AIGWMCPToolDBParam();
                $obj->deserialize($value);
                array_push($this->Params, $obj);
            }
        }

        if (array_key_exists("Database",$param) and $param["Database"] !== null) {
            $this->Database = $param["Database"];
        }

        if (array_key_exists("Table",$param) and $param["Table"] !== null) {
            $this->Table = $param["Table"];
        }
    }
}
