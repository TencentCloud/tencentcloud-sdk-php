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
 * 获取SQL脚本运行记录结果返回
 *
 * @method string getContent() 获取执行内容
 * @method void setContent(string $Content) 设置执行内容
 * @method string getCostTime() 获取执行耗时(毫秒)
 * @method void setCostTime(string $CostTime) 设置执行耗时(毫秒)
 * @method string getCreateTime() 获取执行开始时间
 * @method void setCreateTime(string $CreateTime) 设置执行开始时间
 * @method string getDashBoardConf() 获取Dashboard 配置
 * @method void setDashBoardConf(string $DashBoardConf) 设置Dashboard 配置
 * @method string getData() 获取结果数据
 * @method void setData(string $Data) 设置结果数据
 * @method string getResultFilePath() 获取结果文件路径
 * @method void setResultFilePath(string $ResultFilePath) 设置结果文件路径
 * @method array getResultSchema() 获取结果字段列表
 * @method void setResultSchema(array $ResultSchema) 设置结果字段列表
 * @method string getTotalCount() 获取结果总行数
 * @method void setTotalCount(string $TotalCount) 设置结果总行数
 */
class GetQueryRunRsp extends AbstractModel
{
    /**
     * @var string 执行内容
     */
    public $Content;

    /**
     * @var string 执行耗时(毫秒)
     */
    public $CostTime;

    /**
     * @var string 执行开始时间
     */
    public $CreateTime;

    /**
     * @var string Dashboard 配置
     */
    public $DashBoardConf;

    /**
     * @var string 结果数据
     */
    public $Data;

    /**
     * @var string 结果文件路径
     */
    public $ResultFilePath;

    /**
     * @var array 结果字段列表
     */
    public $ResultSchema;

    /**
     * @var string 结果总行数
     */
    public $TotalCount;

    /**
     * @param string $Content 执行内容
     * @param string $CostTime 执行耗时(毫秒)
     * @param string $CreateTime 执行开始时间
     * @param string $DashBoardConf Dashboard 配置
     * @param string $Data 结果数据
     * @param string $ResultFilePath 结果文件路径
     * @param array $ResultSchema 结果字段列表
     * @param string $TotalCount 结果总行数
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

        if (array_key_exists("CostTime",$param) and $param["CostTime"] !== null) {
            $this->CostTime = $param["CostTime"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("DashBoardConf",$param) and $param["DashBoardConf"] !== null) {
            $this->DashBoardConf = $param["DashBoardConf"];
        }

        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = $param["Data"];
        }

        if (array_key_exists("ResultFilePath",$param) and $param["ResultFilePath"] !== null) {
            $this->ResultFilePath = $param["ResultFilePath"];
        }

        if (array_key_exists("ResultSchema",$param) and $param["ResultSchema"] !== null) {
            $this->ResultSchema = [];
            foreach ($param["ResultSchema"] as $key => $value){
                $obj = new QueryResultColumn();
                $obj->deserialize($value);
                array_push($this->ResultSchema, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }
    }
}
